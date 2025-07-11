@if (Session::get('success'))
        <div class=" alert alert-success">
            {{ Session::get('success') }}
        </div>
    @elseif (Session::get('fail'))
    <div class=" alert alert-danger">
        {{ Session::get('fail') }}
    </div>
    @endif

    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement(
                {
                    pageLanguage: 'en',
                    includedLanguages: 'en,sw,fr',
                    layout: google.translate.TranslateElement.InlineLayout.SIMPLE // Optional: Simple dropdown layout
                },
                'google_translate_element'
            );
        }
      </script>
      <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>