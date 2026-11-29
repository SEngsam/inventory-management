<footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col fs-13 text-muted text-center">
                &copy; {{ now()->year }} ·
                {!! __('Made with :heart by :author', [
                    'heart' => '<span class="mdi mdi-heart text-danger"></span>',
                    'author' => '<a href="https://www.linkedin.com/in/devsana-mousa" class="text-reset fw-semibold" target="_blank" rel="noopener">Sana Mousa</a>',
                ]) !!}
            </div>
        </div>
    </div>
</footer>
