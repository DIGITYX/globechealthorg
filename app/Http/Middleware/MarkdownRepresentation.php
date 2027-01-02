<?php

namespace App\Http\Middleware;

use Closure;
use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serves a Markdown version of a public page to a client that asks for one.
 *
 * A reading agent that only wants the words should not have to download and
 * parse 278 KB of Bootstrap markup to find a course fee. When the request says
 * "Accept: text/markdown" this middleware renders the page exactly as normal -
 * same controller, same view, same permissions - and then hands back the
 * content of that page as Markdown instead of HTML. The same URL, one
 * representation chosen by the client, which is what Accept is for.
 *
 * Three things keep this safe:
 *
 *  - It NEVER changes what the page contains. The HTML is produced first, by
 *    the ordinary request, so a page an agent may not see stays unseen: a
 *    redirect to login is still a redirect, a 404 is still a 404.
 *  - It only touches public pages. Admin, centre, staff, student-portal,
 *    platform and API paths are left alone, so nobody can pull a panel screen
 *    out as plain text.
 *  - It advertises itself with Vary: Accept, so a cache in front of the site
 *    can never hand HTML to one client and Markdown to another by mistake.
 *
 * The conversion is deliberately conservative: headings, paragraphs, lists,
 * tables, links and images survive; navigation, the footer, modals, scripts
 * and anything marked no-print are dropped, because they are chrome rather
 * than content. Nothing is invented - whatever the page does not say, the
 * Markdown does not say either.
 */
class MarkdownRepresentation
{
    /** Paths that never get a Markdown representation, whatever is asked for. */
    private const PRIVATE_PATHS = [
        'admin', 'admin/*', 'institute', 'institute/*', 'panel/*', 'platform',
        'platform/*', 'api/*', 'student-portal', 'student-portal/*',
        'staff-dashboard', 'staff-dashboard/*', 'learn', 'learn/*', 'erp/*',
        'online-exam/*', 'exam-manage/*', 'exam-evaluate/*', 'exam-invigilate/*',
        'class-manage/*', 'lms-manage/*', 'my-fees', 'support-desk/*', 'pay/*',
    ];

    /** Elements whose whole subtree is chrome, not content. */
    private const SKIP_TAGS = [
        'script', 'style', 'noscript', 'svg', 'canvas', 'iframe', 'template',
        'nav', 'header', 'footer', 'button', 'input', 'select', 'textarea',
        'map', 'audio', 'video', 'object', 'embed',
    ];
    // NOT 'form': on /verify the whole explanation of how to check a document
    // sits inside the form, and dropping it left a 306-byte page. The controls
    // inside it are skipped above; the words around them are the content.

    /** A class or id containing any of these marks an element as chrome. */
    private const SKIP_MARKERS = [
        'modal', 'offcanvas', 'navbar', 'dropdown-menu', 'skip-link',
        'visually-hidden', 'sr-only', 'carousel-indicators', 'gahsc-assistant',
        'back-to-top',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (!$this->eligible($request, $response)) {
            return $response;
        }

        // Tell caches the body depends on Accept, on the HTML answer too.
        $this->addVary($response);

        if (!$this->wantsMarkdown($request)) {
            return $response;
        }

        // Laravel empties the body of a HEAD response before middleware unwinds,
        // so there is nothing to convert - but the headers must still describe
        // what a GET of this URL would return, or HEAD would be a lie.
        if ($request->getMethod() === 'HEAD') {
            $response->headers->set('Content-Type', 'text/markdown; charset=UTF-8');

            return $response;
        }

        $markdown = $this->convert((string) $response->getContent(), $request);
        if ($markdown === null) {
            return $response; // Could not parse it; the HTML is still correct.
        }

        $response->setContent($markdown);
        $response->headers->set('Content-Type', 'text/markdown; charset=UTF-8');
        $response->headers->remove('Content-Length');
        $this->addVary($response);

        return $response;
    }

    /** A 200 HTML answer on a public page, asked for with GET or HEAD. */
    private function eligible(Request $request, Response $response): bool
    {
        return in_array($request->getMethod(), ['GET', 'HEAD'], true)
            && $response->getStatusCode() === 200
            && str_contains((string) $response->headers->get('Content-Type'), 'text/html')
            && !$request->is(...self::PRIVATE_PATHS);
    }

    private function addVary(Response $response): void
    {
        $vary = [];
        foreach ($response->headers->all('Vary') as $line) {
            foreach (explode(',', (string) $line) as $token) {
                $token = trim($token);
                if ($token !== '') {
                    $vary[] = $token;
                }
            }
        }
        if (!in_array('Accept', $vary, true)) {
            $vary[] = 'Accept';
            $response->headers->set('Vary', implode(', ', $vary));
        }
    }

    /**
     * Does the client prefer Markdown to HTML?
     *
     * Read properly, with q-values: a browser sends text/html with a high q and
     * the catch-all wildcard with a low one, so it must never be handed
     * Markdown. Markdown wins only when it is named explicitly and rated at
     * least as highly as HTML.
     */
    private function wantsMarkdown(Request $request): bool
    {
        $accept = (string) $request->headers->get('Accept');
        if (!str_contains(strtolower($accept), 'text/markdown')) {
            return false;
        }

        $q = function (string $type) use ($accept): ?float {
            foreach (explode(',', strtolower($accept)) as $part) {
                $bits = array_map('trim', explode(';', $part));
                if (array_shift($bits) !== $type) {
                    continue;
                }
                foreach ($bits as $bit) {
                    if (str_starts_with($bit, 'q=')) {
                        return (float) substr($bit, 2);
                    }
                }

                return 1.0;
            }

            return null;
        };

        $md = $q('text/markdown') ?? 0.0;
        $html = $q('text/html');

        return $md > 0 && ($html === null || $md >= $html);
    }

    /** The page as Markdown, or null when the HTML could not be parsed. */
    private function convert(string $html, Request $request): ?string
    {
        if (trim($html) === '') {
            return null;
        }

        $doc = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $loaded = $doc->loadHTML(
            '<?xml encoding="UTF-8">' . $html,
            LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (!$loaded) {
            return null;
        }

        $title = '';
        foreach ($doc->getElementsByTagName('title') as $node) {
            $title = trim($node->textContent);
            break;
        }

        $body = $doc->getElementsByTagName('body')->item(0);
        if (!$body instanceof DOMElement) {
            return null;
        }

        $out = '';
        $this->walk($body, $out, $request);
        $out = preg_replace("/\n{3,}/", "\n\n", trim($out));

        $head = [];
        if ($title !== '') {
            $head[] = '# ' . $title;
            $head[] = '';
        }
        $head[] = '> Markdown view of <' . $request->url() . '>. The same page as HTML';
        $head[] = '> carries the full design. For an overview of this site, read <'
            . url('llms.txt') . '>.';
        $head[] = '';

        return implode("\n", $head) . "\n" . $out . "\n";
    }

    /** Walk the tree, appending Markdown for anything that is content. */
    private function walk(DOMNode $node, string &$out, Request $request): void
    {
        foreach ($node->childNodes as $child) {
            if ($child instanceof DOMText) {
                $text = $this->inlineText($child->textContent);
                if ($text !== '') {
                    $out .= $text;
                }

                continue;
            }

            if (!$child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->nodeName);

            if (in_array($tag, self::SKIP_TAGS, true) || $this->isChrome($child)) {
                continue;
            }

            switch ($tag) {
                case 'h1': case 'h2': case 'h3': case 'h4': case 'h5': case 'h6':
                    $text = $this->inlineTrim($child->textContent);
                    if ($text !== '') {
                        $out .= "\n\n" . str_repeat('#', (int) substr($tag, 1)) . ' ' . $text . "\n\n";
                    }
                    break;

                case 'br':
                    $out .= "\n";
                    break;

                case 'hr':
                    $out .= "\n\n---\n\n";
                    break;

                case 'p': case 'div': case 'section': case 'article': case 'aside':
                case 'main': case 'figure': case 'figcaption': case 'address':
                    $inner = '';
                    $this->walk($child, $inner, $request);
                    $inner = trim($inner, " \t");
                    if (trim($inner) !== '') {
                        $out .= "\n\n" . $inner . "\n\n";
                    }
                    break;

                case 'strong': case 'b':
                    $text = $this->inlineTrim($child->textContent);
                    if ($text !== '') {
                        $this->gap($out);
                    }
                    $out .= $text === '' ? '' : '**' . $text . '**';
                    break;

                case 'em': case 'i':
                    $text = $this->inlineTrim($child->textContent);
                    if ($text !== '') {
                        $this->gap($out);
                    }
                    $out .= $text === '' ? '' : '*' . $text . '*';
                    break;

                case 'code': case 'kbd': case 'samp':
                    $text = $this->inlineTrim($child->textContent);
                    if ($text !== '') {
                        $this->gap($out);
                    }
                    $out .= $text === '' ? '' : '`' . $text . '`';
                    break;

                case 'pre':
                    $text = rtrim($child->textContent);
                    if (trim($text) !== '') {
                        $out .= "\n\n```\n" . $text . "\n```\n\n";
                    }
                    break;

                case 'blockquote':
                    $inner = '';
                    $this->walk($child, $inner, $request);
                    $inner = trim($inner);
                    if ($inner !== '') {
                        $out .= "\n\n> " . str_replace("\n", "\n> ", $inner) . "\n\n";
                    }
                    break;

                case 'a':
                    $rendered = $this->link($child, $request);
                    if ($rendered !== '') {
                        $this->gap($out);
                        $out .= $rendered;
                    }
                    break;

                case 'img':
                    $src = $this->absolute($child->getAttribute('src'), $request);
                    $alt = $this->inlineTrim($child->getAttribute('alt'));
                    if ($src !== '') {
                        $this->gap($out);
                        $out .= '![' . $alt . '](' . $src . ')';
                    }
                    break;

                case 'ul': case 'ol':
                    $out .= "\n\n" . $this->list($child, $request, $tag === 'ol') . "\n\n";
                    break;

                case 'table':
                    $out .= "\n\n" . $this->table($child, $request) . "\n\n";
                    break;

                case 'dl':
                    $inner = '';
                    foreach ($child->childNodes as $dChild) {
                        if (!$dChild instanceof DOMElement) {
                            continue;
                        }
                        $text = $this->inlineTrim($dChild->textContent);
                        if ($text === '') {
                            continue;
                        }
                        $inner .= strtolower($dChild->nodeName) === 'dt'
                            ? "\n- **" . $text . '**'
                            : ': ' . $text;
                    }
                    if (trim($inner) !== '') {
                        $out .= "\n" . $inner . "\n\n";
                    }
                    break;

                default:
                    $this->walk($child, $out, $request);
            }
        }
    }

    /**
     * A space before inline syntax glued to the previous word.
     *
     * The fact strips on a course page are <span>Total fees</span><strong>
     * 10,000</strong> with no whitespace between them, which would come out as
     * "Total fees**10,000**" - one run-on word to a reader.
     */
    private function gap(string &$out): void
    {
        if ($out !== '' && preg_match('/[^\s]$/u', $out)) {
            $out .= ' ';
        }
    }

    /** Is this element page chrome rather than content? */
    private function isChrome(DOMElement $el): bool
    {
        $marks = strtolower($el->getAttribute('class') . ' ' . $el->getAttribute('id'));
        if ($marks !== ' ') {
            foreach (self::SKIP_MARKERS as $marker) {
                if (str_contains($marks, $marker)) {
                    return true;
                }
            }
        }

        return $el->getAttribute('aria-hidden') === 'true'
            || str_contains(strtolower($el->getAttribute('style')), 'display:none');
    }

    private function link(DOMElement $el, Request $request): string
    {
        $text = $this->inlineTrim($el->textContent);
        $href = $this->absolute($el->getAttribute('href'), $request);

        if ($text === '') {
            return '';
        }
        if ($href === '' || str_starts_with($href, 'javascript:') || str_starts_with($href, '#')) {
            return $text;
        }

        return '[' . $text . '](' . $href . ')';
    }

    private function list(DOMElement $el, Request $request, bool $ordered): string
    {
        $lines = [];
        $n = 0;
        foreach ($el->childNodes as $child) {
            if (!$child instanceof DOMElement || strtolower($child->nodeName) !== 'li') {
                continue;
            }
            if ($this->isChrome($child)) {
                continue;
            }
            $inner = '';
            $this->walk($child, $inner, $request);
            $inner = trim(preg_replace("/\s*\n\s*/", ' ', $inner));
            if ($inner === '') {
                continue;
            }
            $n++;
            $lines[] = ($ordered ? $n . '. ' : '- ') . $inner;
        }

        return implode("\n", $lines);
    }

    private function table(DOMElement $el, Request $request): string
    {
        $rows = [];
        foreach ($el->getElementsByTagName('tr') as $tr) {
            $cells = [];
            foreach ($tr->childNodes as $cell) {
                if (!$cell instanceof DOMElement) {
                    continue;
                }
                if (!in_array(strtolower($cell->nodeName), ['td', 'th'], true)) {
                    continue;
                }
                $inner = '';
                $this->walk($cell, $inner, $request);
                $cells[] = str_replace('|', '\\|', trim(preg_replace("/\s*\n\s*/", ' ', $inner)));
            }
            if ($cells !== []) {
                $rows[] = $cells;
            }
        }

        if ($rows === []) {
            return '';
        }

        $width = max(array_map('count', $rows));
        $lines = [];
        foreach ($rows as $i => $cells) {
            $cells = array_pad($cells, $width, '');
            $lines[] = '| ' . implode(' | ', $cells) . ' |';
            if ($i === 0) {
                $lines[] = '|' . str_repeat(' --- |', $width);
            }
        }

        return implode("\n", $lines);
    }

    /** The same, trimmed - for text that goes inside Markdown syntax. */
    private function inlineTrim(string $text): string
    {
        return trim($this->inlineText($text));
    }

    /** Collapse whitespace and escape the few characters Markdown would eat. */
    private function inlineText(string $text): string
    {
        $text = preg_replace('/\s+/u', ' ', html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        return trim(str_replace(['[', ']'], ['\\[', '\\]'], $text)) === ''
            ? ''
            : str_replace(['[', ']'], ['\\[', '\\]'], $text);
    }

    /** Make a link or image target absolute, so the Markdown stands alone. */
    private function absolute(string $url, Request $request): string
    {
        $url = trim($url);
        if ($url === '' || str_starts_with($url, '//') || preg_match('~^[a-z][a-z0-9+.-]*:~i', $url)) {
            return $url; // already absolute, or mailto:/tel:/data:
        }

        return rtrim($request->getSchemeAndHttpHost(), '/') . '/' . ltrim($url, '/');
    }
}
