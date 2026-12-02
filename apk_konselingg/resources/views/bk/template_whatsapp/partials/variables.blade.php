<div class="wa-info">
    <div class="wa-info-icon"><i class="fa fa-code"></i></div>
    <div><strong>Teks otomatis</strong>
        <div class="text-muted mt-1">Klik variabel untuk menyalinnya, lalu tempelkan ke isi pesan.</div>
        <div class="wa-variable-list">
            @foreach ($variables as $variable => $description)
                <button type="button" class="wa-variable" data-copy="{{ $variable }}"
                    title="{{ $description }}">{{ $variable }}</button>
            @endforeach
        </div>
    </div>
</div>
