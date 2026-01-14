<div class="container-fluid pt-5 pb-5" id="alur-pendaftaran"> 
    <div class="row justify-content-center">
        <div class="col-12 text-center font-weight-bold h4 mb-3 mt-4">Alur Pendaftaran</div>
        <div class="col-12 mb-3 d-flex justify-content-center">
            <hr style="width: 100px; border-top: 3px solid #1E90FF;">
        </div>
        <div class="col-12 col-lg-10 col-md-10 mb-3"> 
            {{-- Menggunakan kurung kurawal untuk evaluasi Null Coalescing yang benar --}}
            <img src="{{ asset('assets/uploads/landing/'. ($alur?->file ?? 'default.png')) }}" 
                class="img-alur" width="100%" alt="Alur Pendaftaran">
        </div>
    </div>
</div>