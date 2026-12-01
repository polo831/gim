<?php 
/**
 * Controllador 
 */

class Controller
{

	protected $title = 'ISEI 4030 | Proyecto Final';
	protected static $path;
	protected static $sessionStatus;
	protected static $ruta;

    public static function ruta(){

		$camino = $_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"];
		$camino = str_replace('?', '&', $camino);
		$removerUrl = $_SERVER['QUERY_STRING'];

		$removerUrl = str_replace('url=','', $removerUrl);
		$camino = str_replace($removerUrl,'', $camino);

		$camino = $_SERVER["REQUEST_SCHEME"].'://'.$camino;

		self::$ruta = $camino;
    }



	public function actionIndex($var = null){
		$this->action404();
	}

	public function action404(){
		http_response_code(404);
		echo "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'><title>GymControl - 404 No Encontrado</title>";
		echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
		echo "<link href='/gim/public/css/gym-auth.css' rel='stylesheet'>";
		echo "</head><body class='gym-auth-body'>";
		echo "<main class='gym-card text-center'>";
		echo "<div class='gym-brand-title mb-2'><span class='brand-white'>Gym</span><span class='brand-blue'>Control</span></div>";
		echo "<div class='gym-divider gym-divider--glow'></div>";
		echo "<h1 class='display-1 fw-bold text-white mb-1'>404</h1><p class='fs-5 mb-4' style='color:#cbd5e1;'>Página no encontrada</p>";
		echo "<a href='/gim/app/views/index.php' class='gym-btn-primary text-decoration-none'>Ir al Inicio</a>";
		echo "</main></body></html>";
		exit();
	}
	
	public static function path(){
		if (isset($_GET['url'])) {
			$url = explode('/', $_GET['url']);
			if (count($url)> 1) {
				$dirFiles ='';
				for ($i=1; $i < count($url); $i++) { 
					$dirFiles .= '../';
				}
			}else{
				$dirFiles = '';
			} 
		}else{
			$dirFiles = '';
		}
		self::$path = $dirFiles;
	}

	protected function viewDir($nameSpace){
		$replace = array($nameSpace,'Controller');
		$viewDir = str_replace($replace , '', get_class($this)).'/';
		$viewDir = str_replace('\\', '', $viewDir);
		$viewDir = strtolower($viewDir);
		return $viewDir;
	}

	protected static function loadJS($vars = [], $specific_controller = null){

		// if (isset($_GET['url'])) {
			if (!isset($specific_controller)) {
				$url = explode('/', $_GET['url']);
				$controller = $url[0];

			}else{
				$controller = strtolower($specific_controller);
			}

				$arr =[];

				foreach ($vars as $key => $value) {
					$$key = $value;
					$arr["#$key#"] = $value;
				}
				// echo "<pre>";
				// var_dump($arr);
				// echo "</pre>";

			$resultado = file_get_contents(APP_PATH."helpers/js/".$controller."_js".".php");
			$resultado = strtr($resultado,$arr);


			return $resultado;
	}

	protected static function loadLibreria($vars, $type, $name){
			$arr =[];

			foreach ($vars as $key => $value) {
				$$key = $value;
				$arr =["#$key#" =>  $value];
			}

			// var_dump($arr);

			$resultado = file_get_contents(APP_PATH."librerias/".$type."/".$name.".".$type);
			$resultado = strtr($resultado,$arr);
			if ($type == 'js') {
				$result = "<script>$resultado</script>";
			}elseif ($type == 'css') {
				$result = "<style>$resultado</style>";
			}
			return $result;
	}

	protected static function tokenSeguro(){
		$longitud = 25;
		return bin2hex(random_bytes(($longitud - ($longitud % 2)) / 2));
	}



}