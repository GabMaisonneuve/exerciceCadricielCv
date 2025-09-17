<!-- Education-->
    @extends('master')
    @section('title', 'Home')
    @section('content')
        
    <section class="resume-section" id="education">
        <div class="resume-section-content">
            <h2 class="mb-5">Education</h2>
            <div class="d-flex flex-column flex-md-row justify-content-between mb-5">
                <div class="flex-grow-1">
                    <h3 class="mb-0">Collège de Maisonneuve</h3>
                    <div class="subheading mb-3">AEC</div>
                    <div>Computer Science - Web Development</div>
                    <p>GPA: 3.23</p>
                </div>
                <div class="flex-shrink-0"><span class="text-primary">October 2024 - February 2026</span></div>
            </div>
            <div class="d-flex flex-column flex-md-row justify-content-between">
                <div class="flex-grow-1">
                    <h3 class="mb-0">Augustin Norbert Morin</h3>
                    <div class="subheading mb-3">DES</div>
                    <p>GPA: 3.56</p>
                </div>
                <div class="flex-shrink-0"><span class="text-primary">September 2013 - June 2019</span></div>
            </div>
        </div>
    </section>
    <hr class="m-0" />
    @endsection('content');