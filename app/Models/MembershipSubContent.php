<?php

namespace App\Models;

/**
 * Content sections for the membership sub-pages (awards, nomination, honorary
 * awards, social & community engagement, consultant, volunteer). Generated
 * from the original page designs so the hero, motto, FAQ list and closing CTA
 * stay admin-editable through the same AboutUsContent storage as every other
 * page.
 */
class MembershipSubContent
{
    public static function pages(): array
    {
        return array (
  'awards-recognition' => 
  array (
    'nav' => 'Awards & Recognition',
    'sections' => 
    array (
      'hero' => 
      array (
        'type' => 'single',
        'label' => 'Hero banner',
        'defaults' => 
        array (
          'subtitle' => org_name('Globe Allied Healthcare Skill Council'),
          'title' => 'Awards &amp; <span>Recognition</span>',
          'body' => ('' . org_short('GAHSC') . ' believes that meaningful achievements, professional contribution, educational excellence, innovation and community service deserve appropriate appreciation. Explore our recognition framework, award categories and nomination process.'),
        ),
      ),
      'motto' => 
      array (
        'type' => 'items',
        'label' => 'Hero motto words',
        'fields' => 
        array (
          0 => 'title',
        ),
        'defaults' => 
        array (
          'items' => 
          array (
            0 => 
            array (
              'title' => 'Recognising Excellence',
            ),
            1 => 
            array (
              'title' => 'Appreciating Contribution',
            ),
            2 => 
            array (
              'title' => 'Encouraging Impact',
            ),
          ),
        ),
      ),
      'faqs' => 
      array (
        'type' => 'items',
        'label' => 'FAQ questions',
        'fields' => 
        array (
          0 => 'title',
          1 => 'text',
        ),
        'defaults' => 
        array (
          'items' => 
          array (
            0 => 
            array (
              'title' => 'Who can be nominated?',
              'text' => 'Eligible students, professionals, educators, trainers, researchers, volunteers, organisations and other eligible contributors may be nominated depending on the award category.',
            ),
            1 => 
            array (
              'title' => 'Can I nominate myself?',
              'text' => 'Yes, where self-nomination is permitted.',
            ),
            2 => 
            array (
              'title' => 'Can I nominate someone else?',
              'text' => 'Yes, where third-party nominations are permitted.',
            ),
            3 => 
            array (
              'title' => 'Is membership compulsory for receiving an award?',
              'text' => 'Not necessarily. Eligibility depends on the specific award programme.',
            ),
            4 => 
            array (
              'title' => 'Does nomination guarantee an award?',
              'text' => 'No.',
            ),
            5 => 
            array (
              'title' => 'Will every nominee receive a certificate?',
              'text' => 'Not necessarily. Recognition depends on the specific programme and outcome.',
            ),
            6 => 
            array (
              'title' => 'Can an organisation be nominated?',
              'text' => 'Yes, where institutional or organisational awards are available.',
            ),
            7 => 
            array (
              'title' => 'Can students be nominated?',
              'text' => 'Yes, subject to the applicable award criteria.',
            ),
            8 => 
            array (
              'title' => 'Can previous achievements be considered?',
              'text' => 'Yes, where they are relevant to the particular award category and adequately supported.',
            ),
            9 => 
            array (
              'title' => 'Can false information affect my nomination?',
              'text' => 'Yes. False or misleading information may result in disqualification.',
            ),
            10 => 
            array (
              'title' => 'Can award recipients mention the award professionally?',
              'text' => 'Yes, provided the recognition is represented accurately and without misleading regulatory or government-related claims.',
            ),
            11 => 
            array (
              'title' => 'Does an award provide a professional licence?',
              'text' => 'No. An award or recognition does not itself confer professional registration or licensing.',
            ),
          ),
        ),
      ),
      'cta' => 
      array (
        'type' => 'single',
        'label' => 'Closing call to action',
        'defaults' => 
        array (
          'title' => 'Do You Know Someone Who Deserves Recognition?',
          'body' => 'Recognise meaningful achievements, professional excellence, innovation and community contribution.',
        ),
      ),
    ),
  ),
  'award-nomination' => 
  array (
    'nav' => 'Award Nomination',
    'sections' => 
    array (
      'hero' => 
      array (
        'type' => 'single',
        'label' => 'Hero banner',
        'defaults' => 
        array (
          'subtitle' => org_name('Globe Allied Healthcare Skill Council'),
          'title' => 'Award <span>Nomination</span>',
          'body' => ('' . org_short('GAHSC') . ' gives eligible individuals and organisations the opportunity to nominate deserving candidates for appropriate awards and recognition programmes, recognising meaningful achievement in education, healthcare, skill development, research, innovation, community service and more.'),
        ),
      ),
      'motto' => 
      array (
        'type' => 'items',
        'label' => 'Hero motto words',
        'fields' => 
        array (
          0 => 'title',
        ),
        'defaults' => 
        array (
          'items' => 
          array (
            0 => 
            array (
              'title' => 'Recognise Excellence',
            ),
            1 => 
            array (
              'title' => 'Nominate Achievement',
            ),
            2 => 
            array (
              'title' => 'Inspire Others',
            ),
          ),
        ),
      ),
      'faqs' => 
      array (
        'type' => 'items',
        'label' => 'FAQ questions',
        'fields' => 
        array (
          0 => 'title',
          1 => 'text',
        ),
        'defaults' => 
        array (
          'items' => 
          array (
            0 => 
            array (
              'title' => 'Can I nominate myself?',
              'text' => 'Yes, where self-nomination is permitted for the relevant award.',
            ),
            1 => 
            array (
              'title' => 'Can I nominate another person?',
              'text' => 'Yes, where third-party nomination is permitted.',
            ),
            2 => 
            array (
              'title' => 'Can I nominate an organisation?',
              'text' => 'Yes, for applicable institutional or organisational categories.',
            ),
            3 => 
            array (
              'title' => ('Do I need to be a ' . org_short('GAHSC') . ' member to nominate someone?'),
              'text' => 'Not necessarily. The requirement depends on the particular award programme.',
            ),
            4 => 
            array (
              'title' => 'Does nomination guarantee an award?',
              'text' => 'No.',
            ),
            5 => 
            array (
              'title' => 'Can I submit more than one nomination?',
              'text' => 'Where permitted, separate nominations may be submitted for different eligible categories.',
            ),
            6 => 
            array (
              'title' => 'Can one person be nominated for multiple awards?',
              'text' => 'This depends on the rules of the particular award programme.',
            ),
            7 => 
            array (
              'title' => 'Can supporting documents be requested later?',
              'text' => ('Yes. ' . org_short('GAHSC') . ' may request additional information or evidence during verification.'),
            ),
            8 => 
            array (
              'title' => 'Will the nominee be informed?',
              'text' => 'Where appropriate, the nominee may be contacted for confirmation or further information.',
            ),
            9 => 
            array (
              'title' => 'Can a nomination be rejected?',
              'text' => 'Yes, if the nomination does not meet the applicable requirements or sufficient verification cannot be completed.',
            ),
          ),
        ),
      ),
      'cta' => 
      array (
        'type' => 'single',
        'label' => 'Closing call to action',
        'defaults' => 
        array (
          'title' => 'Someone\'s Achievement Deserves to Be Recognised',
          'body' => 'If you know an individual, professional, educator, researcher, volunteer, institution or organisation making a meaningful contribution, consider submitting a nomination.',
        ),
      ),
    ),
  ),
  'honorary-awards' => 
  array (
    'nav' => 'Honorary Awards',
    'sections' => 
    array (
      'hero' => 
      array (
        'type' => 'single',
        'label' => 'Hero banner',
        'defaults' => 
        array (
          'subtitle' => org_name('Globe Allied Healthcare Skill Council'),
          'title' => 'Honorary <span>Awards</span>',
          'body' => ('' . org_short('GAHSC') . ' may provide Honorary Awards / Honorary Recognition to suitably distinguished individuals whose achievements, professional contribution, educational service, research, innovation, leadership, humanitarian contribution or social impact are considered worthy of special recognition.'),
        ),
      ),
      'motto' => 
      array (
        'type' => 'items',
        'label' => 'Hero motto words',
        'fields' => 
        array (
          0 => 'title',
        ),
        'defaults' => 
        array (
          'items' => 
          array (
            0 => 
            array (
              'title' => 'Distinguished Contribution',
            ),
            1 => 
            array (
              'title' => 'Excellence',
            ),
            2 => 
            array (
              'title' => 'Service',
            ),
          ),
        ),
      ),
      'faqs' => 
      array (
        'type' => 'items',
        'label' => 'FAQ questions',
        'fields' => 
        array (
          0 => 'title',
          1 => 'text',
        ),
        'defaults' => 
        array (
          'items' => 
          array (
            0 => 
            array (
              'title' => 'What is an Honorary Award?',
              'text' => 'It is a form of special recognition for eligible distinguished contribution or achievement.',
            ),
            1 => 
            array (
              'title' => 'Is an Honorary Award a degree?',
              'text' => 'No. An organisational honorary recognition should not be represented as an academic degree.',
            ),
            2 => 
            array (
              'title' => 'Who can receive honorary recognition?',
              'text' => 'Eligible individuals with notable contributions may be considered according to the applicable criteria.',
            ),
            3 => 
            array (
              'title' => 'Can I nominate another person?',
              'text' => 'Yes, where third-party nomination is permitted.',
            ),
            4 => 
            array (
              'title' => 'Can I nominate myself?',
              'text' => 'Yes, where self-nomination is permitted.',
            ),
            5 => 
            array (
              'title' => ('Is ' . org_short('GAHSC') . ' membership compulsory?'),
              'text' => 'Not necessarily. The requirement depends on the particular programme.',
            ),
            6 => 
            array (
              'title' => 'Does application guarantee selection?',
              'text' => 'No.',
            ),
            7 => 
            array (
              'title' => 'Will documents be verified?',
              'text' => ('' . org_short('GAHSC') . ' may request verification where appropriate.'),
            ),
            8 => 
            array (
              'title' => 'Can an organisation recommend someone?',
              'text' => 'Yes, where institutional or organisational recommendations are permitted.',
            ),
            9 => 
            array (
              'title' => 'Can an Honorary Award be used as a professional qualification?',
              'text' => 'No.',
            ),
            10 => 
            array (
              'title' => 'Can recipients mention the recognition on their profile?',
              'text' => 'Yes, provided it is described accurately and without misleading claims.',
            ),
            11 => 
            array (
              'title' => 'Can an honorary recognition be withdrawn?',
              'text' => 'It may be reviewed or withdrawn in appropriate circumstances, subject to the applicable process.',
            ),
          ),
        ),
      ),
      'cta' => 
      array (
        'type' => 'single',
        'label' => 'Closing call to action',
        'defaults' => 
        array (
          'title' => 'Apply / Recommend a Distinguished Person',
          'body' => 'Do you know an individual whose contribution deserves special recognition? You can submit an Honorary Award application or recommendation for consideration under the applicable category.',
        ),
      ),
    ),
  ),
  'social-community-engagement' => 
  array (
    'nav' => 'Social & Community Engagement',
    'sections' => 
    array (
      'hero' => 
      array (
        'type' => 'single',
        'label' => 'Hero banner',
        'defaults' => 
        array (
          'subtitle' => org_name('Globe Allied Healthcare Skill Council'),
          'title' => 'Social &amp; Community <span>Engagement</span>',
          'body' => ('' . org_short('GAHSC') . ' recognises the importance of community participation, social responsibility and meaningful engagement beyond the classroom and workplace. Eligible members, volunteers, professionals, students, institutions and other contributors can take part in suitable activities that support education, awareness, skill development and community development.'),
        ),
      ),
      'motto' => 
      array (
        'type' => 'items',
        'label' => 'Hero motto words',
        'fields' => 
        array (
          0 => 'title',
        ),
        'defaults' => 
        array (
          'items' => 
          array (
            0 => 
            array (
              'title' => 'Connect with Communities',
            ),
            1 => 
            array (
              'title' => 'Support Learning',
            ),
            2 => 
            array (
              'title' => 'Promote Awareness',
            ),
            3 => 
            array (
              'title' => 'Create Positive Impact',
            ),
          ),
        ),
      ),
      'faqs' => 
      array (
        'type' => 'items',
        'label' => 'FAQ questions',
        'fields' => 
        array (
          0 => 'title',
          1 => 'text',
        ),
        'defaults' => 
        array (
          'items' => 
          array (
            0 => 
            array (
              'title' => 'Who can participate in community engagement?',
              'text' => 'Eligible members, volunteers, students, professionals, institutions and other suitable participants may participate.',
            ),
            1 => 
            array (
              'title' => ('Do I have to be a ' . org_short('GAHSC') . ' member?'),
              'text' => 'Not necessarily. Requirements may vary by activity.',
            ),
            2 => 
            array (
              'title' => 'Can I propose my own community initiative?',
              'text' => 'Yes, where the proposal facility is available and the initiative meets applicable requirements.',
            ),
            3 => 
            array (
              'title' => 'Can students participate?',
              'text' => 'Yes, subject to the activity\'s eligibility and supervision requirements.',
            ),
            4 => 
            array (
              'title' => 'Can healthcare professionals participate?',
              'text' => 'Yes, subject to their applicable qualification, registration and scope of practice.',
            ),
            5 => 
            array (
              'title' => 'Are community activities paid?',
              'text' => 'Community participation does not automatically involve payment.',
            ),
            6 => 
            array (
              'title' => 'Can I receive a certificate?',
              'text' => 'Eligible participants may be considered for appropriate participation or appreciation certificates.',
            ),
            7 => 
            array (
              'title' => 'Can organisations collaborate?',
              'text' => 'Yes, suitable organisations may express interest in collaboration.',
            ),
            8 => 
            array (
              'title' => 'Can I volunteer in my local community?',
              'text' => 'You can indicate your preferred location and activity area through the engagement form.',
            ),
            9 => 
            array (
              'title' => 'Does community participation guarantee an award?',
              'text' => 'No.',
            ),
          ),
        ),
      ),
      'cta' => 
      array (
        'type' => 'single',
        'label' => 'Closing call to action',
        'defaults' => 
        array (
          'title' => '',
          'body' => ('' . org_short('GAHSC') . ' encourages eligible individuals and organisations to contribute responsibly towards meaningful educational, professional and community initiatives.'),
        ),
      ),
    ),
  ),
  'consultant' => 
  array (
    'nav' => 'Join as a Consultant',
    'sections' => 
    array (
      'hero' => 
      array (
        'type' => 'single',
        'label' => 'Hero banner',
        'defaults' => 
        array (
          'subtitle' => org_name('Globe Allied Healthcare Skill Council'),
          'title' => 'Join as a <span>Consultant</span>',
          'body' => ('' . org_short('GAHSC') . ' invites suitably qualified and experienced professionals to contribute as Consultants, Subject Experts, Trainers, Advisors or Professional Resource Persons across academic, skill-development, healthcare, allied healthcare, research, technology and organisational activities.'),
        ),
      ),
      'motto' => 
      array (
        'type' => 'items',
        'label' => 'Hero motto words',
        'fields' => 
        array (
          0 => 'title',
        ),
        'defaults' => 
        array (
          'items' => 
          array (
            0 => 
            array (
              'title' => 'Share Your Expertise',
            ),
            1 => 
            array (
              'title' => 'Support Learning',
            ),
            2 => 
            array (
              'title' => 'Contribute Professionally',
            ),
          ),
        ),
      ),
      'faqs' => 
      array (
        'type' => 'items',
        'label' => 'FAQ questions',
        'fields' => 
        array (
          0 => 'title',
          1 => 'text',
        ),
        'defaults' => 
        array (
          'items' => 
          array (
            0 => 
            array (
              'title' => 'Who can apply as a consultant?',
              'text' => 'Suitably qualified and experienced professionals, educators, trainers, researchers, healthcare/allied healthcare professionals, industry experts and other specialists.',
            ),
            1 => 
            array (
              'title' => ('Do I need to be a ' . org_short('GAHSC') . ' member?'),
              'text' => 'Not necessarily, unless a particular consultancy opportunity specifies membership as a requirement.',
            ),
            2 => 
            array (
              'title' => 'Does applying guarantee consultancy work?',
              'text' => 'No.',
            ),
            3 => 
            array (
              'title' => 'Does joining the Consultant Network guarantee payment?',
              'text' => 'No. Payment applies only where a specific paid assignment and commercial terms are agreed.',
            ),
            4 => 
            array (
              'title' => 'Can a student apply?',
              'text' => 'Students generally would not be considered unless they have specific relevant expertise and meet the requirements of the role.',
            ),
            5 => 
            array (
              'title' => 'Can healthcare professionals apply?',
              'text' => 'Yes, subject to their qualifications, registration and applicable professional requirements.',
            ),
            6 => 
            array (
              'title' => 'Can I work remotely?',
              'text' => 'Some assignments may permit online or remote engagement.',
            ),
            7 => 
            array (
              'title' => 'Can consultants work on multiple projects?',
              'text' => 'This depends on availability, conflicts of interest and the terms of each assignment.',
            ),
            8 => 
            array (
              'title' => 'Will my profile be published?',
              'text' => 'Only appropriate information may be published, subject to consent and organisational requirements.',
            ),
            9 => 
            array (
              'title' => 'Is there an application fee?',
              'text' => 'If any fee applies to a specific programme or process, it is clearly disclosed before payment.',
            ),
            10 => 
            array (
              'title' => 'Can I update my consultant profile?',
              'text' => 'Yes, subject to the applicable profile-management process.',
            ),
            11 => 
            array (
              'title' => 'Can I withdraw my application?',
              'text' => 'Yes, before engagement, subject to the applicable process.',
            ),
          ),
        ),
      ),
      'cta' => 
      array (
        'type' => 'single',
        'label' => 'Closing call to action',
        'defaults' => 
        array (
          'title' => '',
          'body' => 'If you have knowledge, professional experience or specialised expertise that can support education, skill development, research, healthcare-related learning or organisational initiatives, submit your profile for consideration.',
        ),
      ),
    ),
  ),
  'become-a-volunteer' => 
  array (
    'nav' => 'Become a Volunteer',
    'sections' => 
    array (
      'hero' => 
      array (
        'type' => 'single',
        'label' => 'Hero banner',
        'defaults' => 
        array (
          'subtitle' => org_name('Globe Allied Healthcare Skill Council'),
          'title' => 'Volunteer <span>With Us</span>',
          'body' => ('' . org_short('GAHSC') . ' welcomes eligible individuals who are interested in contributing their time, knowledge, skills and experience to suitable educational, professional, community and social initiatives, while developing teamwork, communication, leadership and practical organisational skills.'),
        ),
      ),
      'motto' => 
      array (
        'type' => 'items',
        'label' => 'Hero motto words',
        'fields' => 
        array (
          0 => 'title',
        ),
        'defaults' => 
        array (
          'items' => 
          array (
            0 => 
            array (
              'title' => 'Give Your Time',
            ),
            1 => 
            array (
              'title' => 'Share Your Skills',
            ),
            2 => 
            array (
              'title' => 'Serve the Community',
            ),
            3 => 
            array (
              'title' => 'Create an Impact',
            ),
          ),
        ),
      ),
      'faqs' => 
      array (
        'type' => 'items',
        'label' => 'FAQ questions',
        'fields' => 
        array (
          0 => 'title',
          1 => 'text',
        ),
        'defaults' => 
        array (
          'items' => 
          array (
            0 => 
            array (
              'title' => 'Who can become a volunteer?',
              'text' => 'Students, professionals, educators, members and other eligible individuals may apply.',
            ),
            1 => 
            array (
              'title' => ('Do I need to be a ' . org_short('GAHSC') . ' member?'),
              'text' => 'Not necessarily, unless a particular volunteer activity requires membership.',
            ),
            2 => 
            array (
              'title' => 'Is volunteering paid?',
              'text' => 'Volunteer participation is generally not employment and does not automatically carry payment or stipend.',
            ),
            3 => 
            array (
              'title' => 'Can students volunteer?',
              'text' => 'Yes, subject to activity-specific requirements.',
            ),
            4 => 
            array (
              'title' => 'Can professionals volunteer their expertise?',
              'text' => 'Yes. Professionals may express interest in skill-based volunteering.',
            ),
            5 => 
            array (
              'title' => 'Can I volunteer online?',
              'text' => 'Some activities may be available online or in hybrid mode.',
            ),
            6 => 
            array (
              'title' => 'Will I receive a certificate?',
              'text' => 'A certificate may be considered for eligible completed activities, depending on the applicable programme.',
            ),
            7 => 
            array (
              'title' => 'Does volunteering guarantee a job?',
              'text' => 'No.',
            ),
            8 => 
            array (
              'title' => 'Can volunteers participate in healthcare activities?',
              'text' => 'Only within appropriate educational, awareness or support roles and subject to applicable qualification, authorisation and legal requirements.',
            ),
            9 => 
            array (
              'title' => 'Can I stop volunteering?',
              'text' => 'Yes. Volunteers may request to discontinue their participation.',
            ),
            10 => 
            array (
              'title' => 'Can volunteers receive recognition?',
              'text' => 'Eligible contributions may be considered for appreciation or recognition.',
            ),
            11 => 
            array (
              'title' => 'Can I volunteer in multiple areas?',
              'text' => 'Yes, applicants can indicate multiple areas of interest.',
            ),
          ),
        ),
      ),
      'cta' => 
      array (
        'type' => 'single',
        'label' => 'Closing call to action',
        'defaults' => 
        array (
          'title' => 'Your Skills Can Make a Difference',
          'body' => 'Whether you are a student, professional, educator, healthcare/allied healthcare professional, technology expert, designer, researcher or community contributor, your time and skills may help support meaningful initiatives.',
        ),
      ),
    ),
  ),
);
    }
}
