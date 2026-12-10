<?php
  require_once _KEYMANCOM_INCLUDES . '/includes/template.php';
  require_once _KEYMANCOM_INCLUDES . '/autoload.php';
  use Keyman\Site\com\keyman\DownloadUI;

  // Required
  head([
    'title' =>'Download Keyman for Mac',
    'css' => ['template.css','index.css','desktop-download.css','prism.css'],
    'js' => ['download.js','prism.js'],
    'showMenu' => true
  ]);
?>
<h2 class="red underline">Download Keyman for Mac</h2>
<p>
    Keyman is a program that reconfigures your keyboard to type in another language. This download provides a simple installer for Keyman on Mac.
</p>
<p>
    Keyman <?php echo $stable_version; ?> for Mac is compatible with macOS 10.13 High Sierra and later.
</p>

<h3 class="red underline">Install directly from keyman.com</h3>

<?php
  DownloadUI::downloadLargeCTA('mac', 'stable');
?>

<h3 class="red underline">Install via Homebrew</h3>
<p>You can also install Keyman with <a href='https://brew.sh'>Homebrew</a>:</p>

<pre><code class='language-shell'>brew install --cask keyman</code></pre>

<p>When installing Keyman with Homebrew, you must manually add the Keyman
   input source under:</p>

<p><b>Preferences → Keyboard → Input Sources</b></p>
