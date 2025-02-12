@extends ('components.service-design')

@section('heading')
M.Sc. Nursing
@endsection

@section('content-heading')
Master of Science in Nursing (M.Sc. Nursing)
@endsection

@section('content')
<p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">M.Sc. Nursing is a postgraduate degree, to which those who have successfully completed B.Sc. in nursing from a recognized institute can apply. The two-year program offers specialization in various branches of nursing, such as ambulatory care nursing, cardiac nursing, cardiac intervention nursing, critical care nursing, emergency nursing, pediatric nursing, and many more.</p>
<h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Eligibility criteria for MSc Nursing<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
<ul>
    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Candidates should have completed their B.Sc. degree from a recognized institute.</li>
    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Some institutes have a minimum pass percentage.</li>
    <li class="fs-5" style="color: #7A0202; font-weight: 500;">Many colleges and universities offer admission based on the performance in the entrance exam conducted by them.</li>
</ul>
<h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">MSc Nursing Course Duration and Fees<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
<p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">The average course fees for the two-year degree program are around INR 1.5 Lakhs to INR 3.5 Lakhs, inclusive of all the facilities. The fee in government institutes is comparatively less.</p>
<h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Syllabus of MSc. Nursing<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
<div id="msc-adn">
    <h3 class="fs-4" style="font-weight: 600;">First Year<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
    <div>
        <table class="w-100" style="border: 2px solid #7A0202;">
            <tr>
                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Advanced nursing and allied subjects</td>
            </tr>
            <tr>
                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nursing education</td>
            </tr>
            <tr>
                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Research and statistics</td>
            </tr>
            <tr>
                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Clinical Nursing, I</td>
            </tr>
        </table>
    </div>
    <h3 class="fs-4" style="font-weight: 600;">Second Year<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
    <div>
        <table class="w-100" style="border: 2px solid #7A0202;">
            <tr>
                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Nursing management</td>
            </tr>
            <tr>
                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Clinical Nursing II</td>
            </tr>
            <tr>
                <td class="fs-5 py-2 ps-2 text-start " style="color: #7A0202; font-weight: 500; border: 2px solid #7A0202;">Practical (Clinical nursing, thesis viva, nursing education and management)</td>
            </tr>
        </table>
    </div>
</div>
<h3 class="fs-4 my-3" style="color: #7A0202; font-weight: 600;">Career Scope after MSc Nursing<i class="fa-solid fa-angles-right fa-fade ms-2"></i></h3>
<p class="text-start fs-5" style="color: #7A0202; font-weight: 500;">A nurse with a Postgraduate degree in nursing has chances of getting jobs in multispecialty hospitals, private or government healthcare units, academic or research institutes, nursing homes, old-age homes, and armed forces. They can work as a nursing instructor, staff nurse, nurse assistant, or nursing supervisor. A postgraduate in the field can expect to earn an average annual salary of around INR 1 Lakh to INR 2 Lakhs. With the increasing need for caregivers and nurses in hospitals, healthcare centres, in old age homes, hospice centres, private nurses at home, demand for nurses is on the rise., so placement opportunities are also very good. With many new specialization streams coming up, there is a need for trained nurses who can specialize in these new branches and can even impart the knowledge to other students. There is a perpetual shortage of trained nurses in India and abroad. Indian nurses are always in high demand in other countries because of their diligence and a loving and empathetic nature.</p>
@endsection

@section('css')
<style>
    #nursing .top-section {
        background-color: #F6A12C;
    }

    #nursing .top-section h1 {
        font-size: 60px;
    }

    #nursing-accodion .ui-accordion-content-active {
        height: 150px;
    }

    #nursing-accodion .ui-accordion-header-active {
        background-color: #7A0202;
        color: #F6A12C;
    }

    #nursing-accodion .ui-accordion-header-collapsed {
        color: #7A0202;
    }

    #bsc-accodion .ui-accordion-content-active {
        height: 100% !important;
    }

    #bsc-accodion .ui-accordion-header-active {
        background-color: #7A0202;
        color: #F6A12C;
    }

    #bsc-accodion .ui-accordion-header-collapsed {
        color: #7A0202;
    }

    #adn .ui-accordion-content-active {
        height: 100% !important;
    }

    #adn .ui-accordion-header-active {
        background-color: #7A0202;
        color: #F6A12C;
    }

    #adn .ui-accordion-header-collapsed {
        color: #7A0202;
    }

    #msc-adn .ui-accordion-content-active {
        height: 100% !important;
    }

    #msc-adn .ui-accordion-header-active {
        background-color: #7A0202;
        color: #F6A12C;
    }

    #msc-adn .ui-accordion-header-collapsed {
        color: #7A0202;
    }

    #sp-details li {
        background-color: #F6A12C;
        color: #7A0202;
        padding: 12px 0px;
        font-weight: 600;
        border-bottom: 2px solid #fff;
        text-align: center;
        cursor: pointer;
    }
</style>
@endsection

@section('js')
<script>
    $(document).ready(function() {
        $('#nursing-section-all-btn a').on('click', function() {
            $(this).css({
                'background-color': '#7A0202',
                'color': '#F6A12C'
            });

            $(this).siblings().css({
                'background-color': '#F6A12C',
                'color': '#7A0202'
            });
        });
        $('#gnm-content').siblings().hide();
        $('#gnm').click(function() {
            $('#gnm-content').siblings().hide();
            $('#gnm-content').fadeIn();
        });
        $('#bsc').click(function() {
            $('#bsc-content').siblings().hide();
            $('#bsc-content').fadeIn();
        });
        $('#msc').click(function() {
            $('#msc-content').siblings().hide();
            $('#msc-content').fadeIn();
        });

        $('#nursing-accodion').accordion({
            collapsible: true,
            active: false,
            icons: {
                header: 'ui-icon-plus',
                activeHeader: 'ui-icon-close'
            }
        });

        $('#bsc-accodion').accordion({
            collapsible: true,
            active: false,
            icons: {
                header: 'ui-icon-plus',
                activeHeader: 'ui-icon-close'
            }
        });

        $('.ui-accordion-header-icon').css({
            'float': 'right',
            'margin-top': '0.4%'
        });

        $('.hide-Content-2').hide();
        $('.hide-Content-3').hide();
        $('.hide-Content-4').hide();
        $('.hide-Content-5').hide();
        $('.hide-Content-6').hide();
        $('.hide-Content-7').hide();
        $('.hide-Content-8').hide();
        $('.hide-Content-9').hide();
        $('.hide-Content-10').hide();

        $('#sp-details-content-1').click(function() {
            $('.hide-Content').siblings().hide();
            $('.hide-Content').show('slide');
        });

        $('#sp-details-content-2').click(function() {
            $('.hide-Content-2').siblings().hide();
            $('.hide-Content-2').show('slide');
        });

        $('#sp-details-content-3').click(function() {
            $('.hide-Content-3').siblings().hide();
            $('.hide-Content-3').show('slide');
        });
        $('#sp-details-content-4').click(function() {
            $('.hide-Content-4').siblings().hide();
            $('.hide-Content-4').show('slide');
        });
        $('#sp-details-content-5').click(function() {
            $('.hide-Content-5').siblings().hide();
            $('.hide-Content-5').show('slide');
        });
        $('#sp-details-content-6').click(function() {
            $('.hide-Content-6').siblings().hide();
            $('.hide-Content-6').show('slide');
        });
        $('#sp-details-content-7').click(function() {
            $('.hide-Content-7').siblings().hide();
            $('.hide-Content-7').show('slide');
        });
        $('#sp-details-content-8').click(function() {
            $('.hide-Content-8').siblings().hide();
            $('.hide-Content-8').show('slide');
        });
        $('#sp-details-content-9').click(function() {
            $('.hide-Content-9').siblings().hide();
            $('.hide-Content-9').show('slide');
        });
        $('#sp-details-content-10').click(function() {
            $('.hide-Content-10').siblings().hide();
            $('.hide-Content-10').show('slide');
        });

        $('#content-postBsc').hide();

        $('#view-postBsc').click(function() {
            $('#content-postBsc').slideToggle();
        });

        $('#adn').accordion({
            collapsible: true,
            active: false,
            icons: {
                header: 'ui-icon-arrowthick-1-s',
                activeHeader: 'ui-icon-arrowthick-1-n'
            }
        });

        $('#adn .ui-accordion-header-icon').css({
            'float': 'right',
            'margin-top': '0.4%'
        });

        $('#msc-adn').accordion({
            collapsible: true,
            active: false,
            icons: {
                header: 'ui-icon-arrowthick-1-s',
                activeHeader: 'ui-icon-arrowthick-1-n'
            }
        });

        $('#msc-adn .ui-accordion-header-icon').css({
            'float': 'right',
            'margin-top': '0.4%'
        });

    });
</script>
@endsection