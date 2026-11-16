<!-- Global Toast Container -->
<div id="globalToastContainer" class="fixed top-5 right-5 z-50 flex flex-col space-y-2 pointer-events-none"></div>

@if (session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof window.showToast === 'function') {
                window.showToast("{{ addslashes(session('success')) }}", 'success');
            }
        });
    </script>
@endif

@if (session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof window.showToast === 'function') {
                window.showToast("{{ addslashes(session('error')) }}", 'error');
            }
        });
    </script>
@endif
