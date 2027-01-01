{{--
    Site assistant — the little chat button at the bottom right of every public
    page.

    What it answers with comes from AssistantService, which reads the Council's
    own records and nothing else. It is deliberately not a free-talking bot:
    a made-up answer about fees, eligibility or a result would cost a student
    real money, so when nothing matches it says so and hands over to the office.

    The panel is plain HTML + jQuery (already on the page) with no library and
    no outside request. It opens only when the visitor clicks, so it costs a
    first-time visitor nothing but this markup.
--}}
@php($assistantPrimary = brand('primary', '#7a0202'))

<div id="gahsc-assistant" aria-live="polite">
    <button type="button" id="ga-open" class="ga-fab" aria-expanded="false" aria-controls="ga-panel"
            title="Ask the Council">
        <i class="bi bi-chat-dots-fill" aria-hidden="true"></i>
        <span class="ga-fab-text">Ask us</span>
    </button>

    <section id="ga-panel" class="ga-panel" role="dialog" aria-modal="false" aria-labelledby="ga-title" hidden>
        <header class="ga-head">
            <div>
                <h2 id="ga-title" class="ga-title">Ask the Council</h2>
                <p class="ga-sub">Answers from the Council's own records</p>
            </div>
            <button type="button" id="ga-close" class="ga-close" aria-label="Close">
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>
        </header>

        <div id="ga-log" class="ga-log" tabindex="0">
            <div class="ga-msg ga-bot">
                <p class="mb-2">Ask me about a course, admission, fees, results, certificates, study centres, the Fellowship or membership. Bengali, Hindi or English — whichever is easier.</p>
                <p class="mb-0 ga-small">If the Council has not recorded something, I will say so rather than guess.</p>
                @if(\App\Support\CouncilAi::enabled())
                    <p class="mb-0 mt-2 ga-small">Your question is sent to an outside service to be written up, so please do not type your enrollment number, Aadhaar number or bank details here.</p>
                @endif
            </div>
            <div class="ga-chips">
                <button type="button" class="ga-chip" data-q="How do I take admission?">How do I take admission?</button>
                <button type="button" class="ga-chip" data-q="General Duty Assistant fees">GDA course fees</button>
                <button type="button" class="ga-chip" data-q="Where can I check my result?">Check my result</button>
                <button type="button" class="ga-chip" data-q="Where is my nearest study centre?">Nearest study centre</button>
            </div>
        </div>

        <form id="ga-form" class="ga-form" autocomplete="off">
            <label for="ga-input" class="visually-hidden">Your question</label>
            <input type="text" id="ga-input" class="ga-input" minlength="2" maxlength="500" placeholder="Type your question…" required>
            <button type="submit" id="ga-send" class="ga-send" aria-label="Send">
                <i class="bi bi-send-fill" aria-hidden="true"></i>
            </button>
        </form>
    </section>
</div>

<style>
    /* Bottom LEFT. The WhatsApp button (whatsapp-button component) is fixed at
       bottom right, and when both sat on the right this one covered it and made
       it unclickable — on a phone they overlapped completely. */
    #gahsc-assistant { position: fixed; left: 16px; bottom: 16px; z-index: 1045; }
    @media screen and (max-width: 767.98px) {
        #gahsc-assistant { left: 12px; bottom: 12px; }
        /* Side by side on a narrow screen: the panel must not run off the edge. */
        #gahsc-assistant .ga-panel { width: min(368px, calc(100vw - 24px)); }
    }
    #gahsc-assistant .ga-fab {
        display: flex; align-items: center; gap: .5rem;
        min-height: 48px; padding: 0 1rem; border: 0; border-radius: 999px;
        background: {{ $assistantPrimary }}; color: #fff; box-shadow: 0 .35rem 1rem rgba(0,0,0,.25);
        font-size: .95rem; font-weight: 500; cursor: pointer;
    }
    #gahsc-assistant .ga-fab:hover, #gahsc-assistant .ga-fab:focus-visible { filter: brightness(1.1); outline: none; }
    #gahsc-assistant .ga-fab i { font-size: 1.15rem; }

    #gahsc-assistant .ga-panel {
        width: min(368px, calc(100vw - 32px)); max-height: min(560px, calc(100vh - 96px));
        display: flex; flex-direction: column; overflow: hidden;
        background: #fff; border-radius: .75rem; box-shadow: 0 .75rem 2rem rgba(0,0,0,.3);
    }
    #gahsc-assistant .ga-head {
        display: flex; align-items: flex-start; justify-content: space-between; gap: .5rem;
        padding: .85rem 1rem; background: {{ $assistantPrimary }}; color: #fff;
    }
    #gahsc-assistant .ga-title { font-size: 1rem; font-weight: 600; margin: 0; }
    #gahsc-assistant .ga-sub { font-size: .78rem; margin: .15rem 0 0; opacity: .85; }
    #gahsc-assistant .ga-close {
        min-width: 32px; min-height: 32px; border: 0; border-radius: .4rem;
        background: rgba(255,255,255,.15); color: #fff; cursor: pointer;
    }

    #gahsc-assistant .ga-log { flex: 1 1 auto; overflow-y: auto; padding: .85rem; background: #faf7f7; }
    #gahsc-assistant .ga-msg { border-radius: .6rem; padding: .7rem .85rem; margin-bottom: .6rem; font-size: .9rem; line-height: 1.5; }
    #gahsc-assistant .ga-bot { background: #fff; border: 1px solid {{ $assistantPrimary }}22; }
    #gahsc-assistant .ga-you { background: {{ $assistantPrimary }}; color: #fff; margin-left: 2rem; }
    #gahsc-assistant .ga-msg ul { margin: .4rem 0 0; padding-left: 1.1rem; }
    #gahsc-assistant .ga-msg li { margin-bottom: .25rem; }
    #gahsc-assistant .ga-small { font-size: .78rem; opacity: .75; }
    #gahsc-assistant .ga-links { display: flex; flex-wrap: wrap; gap: .4rem; margin-top: .6rem; }
    #gahsc-assistant .ga-links a {
        font-size: .82rem; text-decoration: none; padding: .35rem .7rem; border-radius: 999px;
        border: 1px solid {{ $assistantPrimary }}55; color: {{ $assistantPrimary }};
    }
    #gahsc-assistant .ga-links a:hover { background: {{ $assistantPrimary }}; color: #fff; }

    #gahsc-assistant .ga-chips { display: flex; flex-wrap: wrap; gap: .4rem; }
    #gahsc-assistant .ga-chip {
        font-size: .8rem; padding: .4rem .7rem; border-radius: 999px; cursor: pointer;
        background: #fff; border: 1px dashed {{ $assistantPrimary }}66; color: {{ $assistantPrimary }};
    }
    #gahsc-assistant .ga-chip:hover { background: {{ $assistantPrimary }}; color: #fff; }

    #gahsc-assistant .ga-form { display: flex; gap: .4rem; padding: .65rem; border-top: 1px solid #0000001a; background: #fff; }
    #gahsc-assistant .ga-input {
        flex: 1 1 auto; min-height: 44px; padding: 0 .75rem; font-size: .9rem;
        border: 1px solid #00000026; border-radius: .5rem;
    }
    #gahsc-assistant .ga-input:focus { outline: 2px solid {{ $assistantPrimary }}55; outline-offset: 1px; }
    #gahsc-assistant .ga-send {
        min-width: 44px; min-height: 44px; border: 0; border-radius: .5rem;
        background: {{ $assistantPrimary }}; color: #fff; cursor: pointer;
    }
    #gahsc-assistant .ga-send[disabled] { opacity: .6; cursor: default; }

    @media print { #gahsc-assistant { display: none; } }
</style>

<script>
    // jQuery is loaded further DOWN this page, so nothing here may touch $ while
    // the page is still being parsed: it threw "$ is not defined", the whole block
    // died, and the Ask us button was left with no click handler at all - pressing
    // it did nothing. DOMContentLoaded fires only after every parser-blocking
    // <script src> in the body has run, so jQuery is certainly there by then.
    (function () {
      function boot() {
        var $root = $('#gahsc-assistant');
        if (!$root.length) { return; }
        var $panel = $('#ga-panel'), $fab = $('#ga-open'), $log = $('#ga-log'), $input = $('#ga-input'), $send = $('#ga-send');
        var busy = false;

        function esc(s) {
            return $('<span>').text(s == null ? '' : String(s)).html();
        }

        function open() {
            $panel.prop('hidden', false);
            $fab.prop('hidden', true).attr('aria-expanded', 'true');
            $input.trigger('focus');
        }

        function close() {
            $panel.prop('hidden', true);
            $fab.prop('hidden', false).attr('aria-expanded', 'false').trigger('focus');
        }

        function say(side, html) {
            $log.append('<div class="ga-msg ga-' + side + '">' + html + '</div>');
            $log.scrollTop($log[0].scrollHeight);
        }

        function ask(question) {
            question = $.trim(question);
            if (!question || busy) { return; }
            busy = true;
            $send.prop('disabled', true);
            $('.ga-chips').remove();
            say('you', '<p class="mb-0">' + esc(question) + '</p>');
            say('bot', '<p class="mb-0 ga-small ga-thinking">Looking it up…</p>');

            $.ajax({
                url: '{{ route('assistant-ask') }}',
                method: 'POST',
                data: { _token: $('meta[name="csrf-token"]').attr('content') || '{{ csrf_token() }}', question: question },
                success: function (res) {
                    $log.find('.ga-thinking').closest('.ga-msg').remove();
                    var html = '<p class="mb-0">' + esc(res.answer) + '</p>';
                    if (res.points && res.points.length) {
                        html += '<ul>';
                        $.each(res.points, function (i, p) { html += '<li>' + esc(p) + '</li>'; });
                        html += '</ul>';
                    }
                    if (res.links && res.links.length) {
                        html += '<div class="ga-links">';
                        $.each(res.links, function (i, l) {
                            html += '<a href="' + esc(l.url) + '">' + esc(l.label) + '</a>';
                        });
                        html += '</div>';
                    }
                    say('bot', html);
                },
                error: function (xhr) {
                    $log.find('.ga-thinking').closest('.ga-msg').remove();
                    var msg;
                    if (xhr.status === 429) {
                        msg = 'That is a lot of questions at once — please wait a moment and ask again.';
                    } else if (xhr.status === 419) {
                        msg = 'This page has been open a long time. Please reload it and ask again.';
                    } else if (xhr.status === 422) {
                        msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Please write your question out a little more fully.';
                    } else {
                        msg = 'Something went wrong at our end. Please use the contact page and the office will answer you.';
                    }
                    say('bot', '<p class="mb-0">' + esc(msg) + '</p>');
                },
                complete: function () {
                    busy = false;
                    $send.prop('disabled', false);
                    $input.val('').trigger('focus');
                }
            });
        }

        $fab.on('click', open);
        $('#ga-close').on('click', close);
        $root.on('keydown', function (e) { if (e.key === 'Escape' && !$panel.prop('hidden')) { close(); } });
        $('#ga-form').on('submit', function (e) { e.preventDefault(); ask($input.val()); });
        $root.on('click', '.ga-chip', function () { ask($(this).data('q')); });
      }
      if (document.readyState === 'loading') {
          document.addEventListener('DOMContentLoaded', boot);
      } else {
          boot();
      }
    })();
</script>
