<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

if(!function_exists('css_url')){
	function css_url($nom)
	{
		return base_url() . 'assets/css/' . $nom . '.css';
	}	
}

if(!function_exists('import_url')){
	function import_url($nom)
	{
		return base_url() . 'importations/' . $nom;
	}	
} 

if(!function_exists('js_url'))
{
	function js_url($nom)
	{
		return base_url() . 'assets/js/' . $nom . '.js';
	} 
}

// helper des images du site --> les repertoriées dans assets
if(!function_exists('img_url'))
{
	function img_url($nom)
	{
		return base_url() . 'assets/img/' . $nom ;
	} 	
}

if(!function_exists('img'))
{
	function img($nom, $alt = '', $class='', $id='')
	{
 		return '<img src="' . img_url($nom) . '" alt="' . $alt . '" class="' . $class . '" id="' . $id . '" />';
 	}	
}

// vidéo
if(!function_exists('video'))
{
	function video($nom, $autoload = '', $class='', $id='',$loop='')
	{
 		return '<video controls loop = "'.$loop.'" src="' . img_url($nom) . '" class="' . $class . '" id="' . $id . '" ></video>';
 	}	
}

if(!function_exists('video_url'))
{
	function video_url($nom)
	{
		return base_url() . 'assets/img/' . $nom ;
	} 	
}


// helper des images des articles du site --> les repertoriées dans uploads
if(!function_exists('img_url_upload'))
{
	function img_url_upload($nom)
	{
		return base_url() . 'uploads/' . $nom ;
	} 	
}

if(!function_exists('img_upload'))
{
	function img_upload($nom, $alt = '', $class='', $id='')
	{
 		return '<img src="' . img_url_upload($nom) . '" alt="' . $alt . '" class="' . $class . '" id="' . $id . '" />';
 	}	
}

/**
 * Résout une URL média (module/gadget/etc.) pour éviter les hosts instables
 * (ex. test.ulif.app → ERR_CONNECTION_RESET) et privilégier les fichiers locaux.
 */
if (!function_exists('media_url'))
{
	function media_url($url, $placeholder = null)
	{
		$placeholder = $placeholder ?: base_url('importations/assets/img/ulif/service.png');

		if ($url === null || trim((string) $url) === '') {
			return $placeholder;
		}

		$url = trim((string) $url);
		$relative = null;

		if (preg_match('~(?:https?://[^/\s]+/)?(uploads/[^\s?#]+)~i', $url, $matches)) {
			$relative = $matches[1];
		} elseif (preg_match('~^/?uploads/~i', $url)) {
			$relative = ltrim($url, '/');
		}

		if ($relative !== null) {
			$localPath = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $relative);
			if (is_file($localPath) && filesize($localPath) > 0) {
				return base_url($relative);
			}

			$host = parse_url(base_url(), PHP_URL_HOST);
			$isLocalHost = $host && preg_match('/^(localhost|127\.0\.0\.1)$/i', $host);
			if (!$isLocalHost) {
				return rtrim(base_url(), '/') . '/' . $relative;
			}

			// En local sans fichier : CDN prod (stable) plutôt que test.ulif.app
			return 'https://ulif.app/' . $relative;
		}

		$rewritten = preg_replace(
			'#^https?://(www\.)?(test\.ulif\.app|ulif\.sc2lhng6673\.universe\.wf)/#i',
			'https://ulif.app/',
			$url
		);

		return $rewritten ?: $placeholder;
	}
}

if(!function_exists('ltext'))
{
    function ltext($key='', $data=[], $lg='fr')
    {

        return $data->{$key.'_'.$lg};
    }
}