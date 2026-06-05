<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Pdf
{
	private $dompdf;
	private $base_path;

	public function __construct()
	{
		$this->base_path = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . 'dompdf' . DIRECTORY_SEPARATOR;

		$this->_register_autoloader();

		require_once $this->base_path . 'src' . DIRECTORY_SEPARATOR . 'Dompdf.php';

		$this->dompdf = new Dompdf\Dompdf();
		$this->dompdf->setPaper('A4', 'portrait');
	}

	private function _register_autoloader()
	{
		$base_path = $this->base_path;

		spl_autoload_register(function ($class) use ($base_path) {
			$prefixes = [
				'Dompdf\\' => $base_path . 'src' . DIRECTORY_SEPARATOR,
				'FontLib\\' => $base_path . 'php-font-lib-1.0.1' . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'FontLib' . DIRECTORY_SEPARATOR,
				'Svg\\' => $base_path . 'php-svg-lib-0.5.4' . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'Svg' . DIRECTORY_SEPARATOR,
				'Masterminds\\' => $base_path . 'html5-php-2.9.0' . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR,
			];

			foreach ($prefixes as $prefix => $base_dir) {
				$len = strlen($prefix);
				if (strncmp($prefix, $class, $len) !== 0) {
					continue;
				}

				$relative_class = substr($class, $len);
				$file = $base_dir . str_replace('\\', DIRECTORY_SEPARATOR, $relative_class) . '.php';

				if (file_exists($file)) {
					require $file;
					return true;
				}
			}

			$classmap = [
				'Dompdf\\Cpdf' => $base_path . 'lib' . DIRECTORY_SEPARATOR . 'Cpdf.php',
			];
			if (isset($classmap[$class])) {
				require $classmap[$class];
				return true;
			}

			return false;
		});
	}

	public function load_html($html, $options = [])
	{
		if (isset($options['paper'])) {
			$this->dompdf->setPaper($options['paper'], $options['orientation'] ?? 'portrait');
		}
		$this->dompdf->loadHtml($html, 'UTF-8');
	}

	public function render()
	{
		$this->dompdf->render();
	}

	public function output($filename = 'document.pdf', $dest = 'D')
	{
		$output = $this->dompdf->output();

		if ($dest === 'D') {
			$this->_force_download($filename, $output);
		} elseif ($dest === 'I') {
			$this->_inline($filename, $output);
		} elseif ($dest === 'F') {
			file_put_contents($filename, $output);
		} else {
			return $output;
		}
	}

	private function _force_download($filename, $output)
	{
		header('Content-Type: application/pdf');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		header('Content-Length: ' . strlen($output));
		header('Cache-Control: private, max-age=0, must-revalidate');
		header('Pragma: public');
		flush();
		echo $output;
		exit;
	}

	private function _inline($filename, $output)
	{
		header('Content-Type: application/pdf');
		header('Content-Disposition: inline; filename="' . $filename . '"');
		header('Content-Length: ' . strlen($output));
		header('Cache-Control: private, max-age=0, must-revalidate');
		flush();
		echo $output;
		exit;
	}
}
