{{--
    File: resources/views/components/toast.blade.php
    Fungsi: Komponen UI reusable: toast
    Deskripsi: Menyediakan modul visual reusable (toast) yang disisipkan pada berbagai tampilan antarmuka.
--}}
<!-- Global Toast Container -->
<div id="globalToastContainer" class="fixed top-5 right-5 z-50 flex flex-col space-y-2 pointer-events-none"></div>

@if (!session()->has('user_preferences') || !empty(session('user_preferences.toast_alert', true)))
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
@endif
