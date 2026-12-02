<x-DefaultLayout>
    <section id="inst-transcript-view">
        @php
            // Display-only (§14): ALL sections (old/22_26/new) show the registry
            // Document Serial No., never the legacy transcript_no. Old adopts the
            // Auth No. system for transcripts too (owner decision).
            // Header branding: 22_26 and new transcripts carry the Globe Allied
            // council name + logo; old transcripts keep the Rural Allied header.
            $__isGlobeSection = in_array($transcript->section ?? '', ['22_26', 'new'], true);
            $__organisation = $__isGlobeSection
                ? org_name('GLOBE ALLIED HEALTHCARE SKILL COUNCIL')
                : 'Rural Allied Healthcare Skill Council of India';
            $__organisationTagline = $__organisation === org_name('GLOBE ALLIED HEALTHCARE SKILL COUNCIL')
                ? org_tagline('An Autonomous Council Registered by Government of India')
                : '(An Autonomous Institution, Recognized by the Government of India)';
            $__serial = null;
            try {
                $__serial = app(\App\Services\DocumentAuthenticationService::class)
                    ->serialFor($transcript, 'TR');
            } catch (\Throwable $e) {
                $__serial = null;
            }
        @endphp
        <div class="container w-50 h-100">
            <div class="card">
                <div class="card-body" style="padding: 40px;">
                    @php
                    $totalTheoryHours = 0;
                    $totalPracticalHours = 0;
                    $grandTotalObtained = 0;
                    $grandTotalMax = 0;
                    @endphp

                    {{-- Logo Section --}}
                    <div style="text-align: center; margin-bottom: 20px;">
                        <div style="width: 100px; height: 100px; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center;">
                            @if($__isGlobeSection)
                                <img src="{{ brand_asset('assets/images/logo.png') }}" alt="{{ org_name('Globe Allied Healthcare Skill Council') }} Logo" style="width: 100%; height: 100%; object-fit: contain;">
                            @elseif(!empty($sign->old_logo))
                                <img src="{{ asset('storage/' . $sign->old_logo) }}" alt="Organization Logo" style="width: 100%; height: 100%; object-fit: contain;">
                            @else
                                <img src="{{ brand_asset('assets/images/old-logo.webp') }}" alt="Organization Logo" style="width: 100%; height: 100%; object-fit: contain;">
                            @endif
                        </div>
                    </div>

                    {{-- Organization Name --}}
                    <div style="text-align: center; margin-bottom: 5px;">
                        <div style="color: #9a2d2d; font-size: 24px; font-weight: 900; text-transform: uppercase; line-height: 1.2;">{{ $__organisation }}</div>
                        <div style="color: #9a2d2d; font-size: 12.5px; margin-top: 3px; text-transform: uppercase; font-weight: bold;">{{ $__organisationTagline }}</div>
                    </div>

                    {{-- Title --}}
                    <div style="text-align: center; margin: 25px 0;">
                        <h2 style="font-size: 32px; color: #9a2d2d; font-weight: normal;">TRANSCRIPT</h2>
                        <p style="font-size: 15px; color: #9a2d2d; margin-top: 8px; font-weight: 600;">SERIAL NO : {{ $__serial ?: '—' }}</p>
                    </div>

                    {{-- Student Information --}}
                    <div style="margin: 25px 0; line-height: 1.8;">
                        <p style="font-size: 16px; color: #9a2d2d; font-weight: bold;">NAME : {{ strtoupper($transcript->student_name) }}</p>
                        <p style="font-size: 16px; color: #9a2d2d; font-weight: bold;">FATHER/HUSBAND NAME : {{ $student->old_fathername ?? '' }}</p>
                        <p style="font-size: 16px; color: #9a2d2d; font-weight: bold;">ENROLLMENT NO : {{ $transcript->enrollment_no }}</p>
                        <p style="font-size: 16px; color: #9a2d2d; font-weight: bold;">COURSE NAME : {{ $transcript->course }}</p>
                        <p style="font-size: 16px; color: #9a2d2d; font-weight: bold;">INSTITUTE/COLLEGE NAME : {{ $transcript->institute_name }}</p>
                        <p style="font-size: 16px; color: #9a2d2d; font-weight: bold;">DATE OF ISSUE : {{ $transcript->issue_date ? \Carbon\Carbon::parse($transcript->issue_date)->format('d-m-Y') : '-' }}</p>
                    </div>

                    {{-- Per-year subject tables (same table structure as the result marksheet) --}}
                    @foreach($yearData as $year)
                    <div style="margin: 20px 0;">
                        <h5 style="color: #9a2d2d; font-weight: bold; margin-bottom: 10px;">{{ $year['year'] }}</h5>
                        <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                            <thead>
                                <tr>
                                    <th rowspan="2" style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">SL<br>NO.</th>
                                    <th rowspan="2" style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">Subject<br>Code</th>
                                    <th rowspan="2" style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">SUBJECT(S)/PAPER(S)</th>
                                    <th colspan="2" style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">Theory Assessment</th>
                                    <th colspan="2" style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">Practical / Internal<br>Assessment</th>
                                    <th rowspan="2" style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">Grade</th>
                                    <th colspan="2" style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">Hours</th>
                                </tr>
                                <tr>
                                    <th style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">F.M.</th>
                                    <th style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">M.O.</th>
                                    <th style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">F.M.</th>
                                    <th style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">M.O.</th>
                                    <th style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">Theory</th>
                                    <th style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; background-color: #ffffff; color: #9a2d2d;">Practical</th>
                                    </tr>
                            </thead>
                            <tbody>
                                @php
                                $yearTheoryMax = 0; $yearTheoryObt = 0;
                                $yearPracticalMax = 0; $yearPracticalObt = 0;
                                @endphp
                                @foreach($year['rows'] as $i => $r)
                                @php
                                $yearTheoryMax += (int) ($r->theory_max_marks ?? 0);
                                $yearTheoryObt += (int) ($r->theory_marks ?? 0);
                                $yearPracticalMax += (int) ($r->practical_max_marks ?? 0);
                                $yearPracticalObt += (int) ($r->practical_marks ?? 0);
                                $totalTheoryHours += (int) ($r->theory_hours ?? 0);
                                $totalPracticalHours += (int) ($r->practical_hours ?? 0);
                                $grandTotalObtained += (int) ($r->theory_marks ?? 0) + (int) ($r->practical_marks ?? 0);
                                $grandTotalMax += (int) ($r->theory_max_marks ?? 0) + (int) ($r->practical_max_marks ?? 0);
                                @endphp
                                <tr>
                                    <td style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $i + 1 }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $r->subject_code ?? '—' }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $r->subject_name }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $r->theory_max_marks }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $r->theory_marks }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $r->practical_max_marks }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $r->practical_marks }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; color: #9a2d2d; text-transform: uppercase;">{{ $r->grade }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $r->hasTheory() ? ($r->theory_hours ?? '—') : '-' }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $r->hasPractical() ? ($r->practical_hours ?? '—') : '-' }}</td>
                                </tr>
                                @endforeach
                                <tr style="font-weight: bold; background-color: #ffffff;">
                                    <td colspan="3" style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; color: #9a2d2d;">YEAR TOTAL</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $yearTheoryMax }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $yearTheoryObt }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $yearPracticalMax }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $yearPracticalObt }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; color: #9a2d2d;"></td>
                                    <td style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $year['theory_hours'] }}</td>
                                    <td style="border: 2px solid #9a2d2d; padding: 8px 6px; text-align: center; font-weight: bold; color: #9a2d2d;">{{ $year['practical_hours'] }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    @endforeach

                    {{-- Grand totals --}}
                    @php
                    $overallPct = $grandTotalMax > 0 ? round(($grandTotalObtained / $grandTotalMax) * 100, 2) : 0;
                    @endphp
                    <div style="margin: 25px 0; font-size: 16px; color: #9a2d2d; line-height: 1.9;">
                        <p><strong>GRAND TOTAL : {{ $grandTotalObtained }} / {{ $grandTotalMax }}</strong></p>
                        <p><strong>PERCENTAGE : {{ $overallPct }}%</strong> &nbsp;&nbsp; <strong>OVERALL GRADE : {{ $overallGrade }}</strong></p>
                        <p><strong>TOTAL THEORY HOURS : {{ $grandTheoryHours }}</strong> &nbsp;&nbsp; <strong>TOTAL PRACTICAL HOURS : {{ $grandPracticalHours }}</strong></p>
                    </div>

                    {{-- Footer Note --}}
                    <div style="text-align: center; margin: 25px 0; font-style: italic; color: #9a2d2d; font-size: 14px; font-weight: 500;">
                        <p>This is a computer generated copy, doesn't require signature or stamp.</p>
                    </div>
                </div>
            </div>
            {{-- Action Buttons -- below the transcript card --}}
            <div class="no-print d-flex justify-content-center align-items-center mt-3">
                <button class="btn text-capitalize btn-outline-primary me-2" onclick="downloadImage();">
                    <i class="bi bi-download me-1"></i> download transcript
                </button>
                <button class="btn text-capitalize btn-outline-secondary me-2" onclick="printTranscript();">
                    <i class="bi bi-printer me-1"></i> print
                </button>
                <a href="{{ url()->previous() }}" class="btn text-capitalize btn-outline-dark">
                    <i class="bi bi-arrow-left me-1"></i> back
                </a>
            </div>
        </div>
    </section>
    @section('extracss')
    <style>
        #inst-transcript-view .container .card {
            min-height: 297mm;
            width: 210mm;
            border: 0;
            border-radius: 0;
        }

        /* Compaction levels — same technique as the result marksheet view. */
        #inst-transcript-view .card.fit-compact .card-body { padding: 22px !important; }
        #inst-transcript-view .card.fit-compact .card-body > div { margin-top: 10px !important; margin-bottom: 10px !important; }
        #inst-transcript-view .card.fit-compact table th,
        #inst-transcript-view .card.fit-compact table td { padding-top: 5px !important; padding-bottom: 5px !important; }
        #inst-transcript-view .card.fit-compact-2 .card-body > div { margin-top: 6px !important; margin-bottom: 6px !important; }
        #inst-transcript-view .card.fit-compact-2 table th,
        #inst-transcript-view .card.fit-compact-2 table td { padding-top: 3px !important; padding-bottom: 3px !important; }

        /* Print → one clean A4 page: only the transcript card prints. */
        @media print {
            @page { size: A4 portrait; margin: 0; }
            html, body {
                margin: 0 !important; padding: 0 !important; background: #fff !important;
            }
            body * { visibility: hidden; }
            #inst-transcript-view, #inst-transcript-view * { visibility: visible; }
            .no-print { display: none !important; }
            #inst-transcript-view { margin: 0 !important; padding: 0 !important; }
            #inst-transcript-view .container {
                width: 210mm !important; max-width: 210mm !important; height: 297mm !important;
                margin: 0 !important; padding: 0 !important;
                overflow: hidden; position: relative;
            }
            #inst-transcript-view .container .card {
                width: 210mm; min-height: 0; margin: 0;
                transform: scale(var(--print-scale, 1));
                transform-origin: top left;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
    @endsection
    @section('extrajscdns')
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
    @endsection
    @section('extrajs')
    <script>
        function fitCard() {
            var card = document.querySelector("#inst-transcript-view .card");
            if (!card) return;
            var PX = 96 / 25.4;
            var A4W = 210 * PX, A4H = 297 * PX;
            card.classList.remove("fit-compact", "fit-compact-2");
            var prevMH = card.style.minHeight, prevT = card.style.transform;
            card.style.transform = "none";
            card.style.minHeight = "0";
            if (card.offsetHeight > A4H) card.classList.add("fit-compact");
            if (card.offsetHeight > A4H) card.classList.add("fit-compact-2");
            var w = card.offsetWidth, h = card.offsetHeight;
            card.style.transform = prevT;
            card.style.minHeight = prevMH;
            if (w > 0 && h > 0) {
                var scale = Math.min(A4W / w, A4H / h, 1);
                document.documentElement.style.setProperty("--print-scale", scale.toFixed(4));
            }
        }
        window.addEventListener("load", fitCard);
        window.addEventListener("beforeprint", fitCard);

        function printTranscript() {
            fitCard();
            window.print();
        }

        function downloadImage() {
            var container = document.querySelector("#inst-transcript-view .card");
            var fileName = "{{ $transcript->student_name }} - Transcript";
            var prevMH = container.style.minHeight;
            container.style.minHeight = "0";
            html2canvas(container, {
                useCORS: true,
                scale: 3,
                windowWidth: document.documentElement.scrollWidth,
                windowHeight: document.documentElement.scrollHeight
            }).then(function(canvas) {
                container.style.minHeight = prevMH;
                var link = document.createElement("a");
                link.download = fileName + ".jpg";
                link.href = canvas.toDataURL('image/jpeg', 1.0);
                link.click();
            }).catch(function(error) {
                container.style.minHeight = prevMH;
                console.error("Error capturing the image: ", error);
            });
        }
    </script>
    @endsection
</x-DefaultLayout>
