<?PHP
require_once __DIR__ . "/HashPassword.php";

final class ValidacionLogin{ 
    
	Private $id;
	Private $usuario;
	Private $contrasena; 
	Private $hastGenerado;
	Private $loginExitoso = 0; // 0 = fallido, 1 = exitoso
	Private $ip;
	Private $pdo;
	

	Public function __construct($usuario,$contrasena, $ipRemoto, $pdo){ 
	
		//$this->usuario  = trim($usuario); 
		//$nombreLimpio = SanitizarEntrada::limpiarCadena($nombre); 

		$this->usuario  = SanitizarEntrada::limpiarCadena($usuario); 
		// La contraseña no se sanitiza (se compara contra el hash); solo se usa tal cual
		$this->contrasena  = (string)$contrasena; 
		$this->ip  = $ipRemoto;

		$this->pdo = $pdo;

		
	} //introduceDatos

 	// Simulación de autenticación (puedes reemplazar con base de datos)

	 Private function generarHash(){
			// Generación del hash mediante la interfaz IHash
			$hash = new HashPassword(13);
			$this->hastGenerado = $hash->generarHash($this->contrasena);
	}// no quisiera que se generará el password en otra parte

	public function logger(){

		$usuariologueado = $this->pdo->log($this->usuario);

		if ($usuariologueado) {
				$this->id =  $usuariologueado->id;
				$this->usuario = $usuariologueado->Usuario; // nombre de usuario real (aunque entre con el correo)
				$this->hastGenerado =  $usuariologueado->HashMagic;
				return true;

		} else {
			   //throw new Exception("Usuario no encontrado");
			   return false;
		}
	} 
	
 	public function autenticar(){
		
			// Se valida con la clase HashPassword (implementa la interfaz IHash)
			$hash = new HashPassword();
			if ($hash->validarHash($this->contrasena, (string)$this->hastGenerado)) {
				// Password valido (sin echo para no ensuciar la salida)
				$this->loginExitoso  = 1;
					
			} else {
				// Password invalido
				$this->loginExitoso  = 0;
			}

	}//función Autentica


	public function getIntentoLogin(){
		return $this->loginExitoso;
	}
	
	
	public function getUsuario(){
    return $this->usuario;
	
	}
	
	// Nueva función para obtener el ID
	 
	public function getId(){
    return $this->id;
	}

	
	public function getContrasena(){
		return $this->contrasena;
		
	}

	public function getHashGenerado(){
		return $this->hastGenerado;
		
	}
	

	public function registrarIntentos(){ 
    
	
	
	
			$cols= "Usuario,
					ipRemoto,
					deteccion_anomalia";
						
			
			$val = "'$this->usuario',   
					'$this->ip',
					'$this->loginExitoso'";
		
			//$db->insert("intentos_login",$cols,$val);


			$data = array(
			"Usuario" => "$this->usuario",
			"ipRemoto" => "$this->ip",
			"deteccion_anomalia" => (int)$this->loginExitoso
			);
			$this->pdo->insertSeguro("intentos_login",$data);
	} 


	// // Cerrar la conexión
		// $stmt = null;
		// $pdo = null;

} //fin ValidacionLogin

/* foreach($result as $key => $value) {
	$resp[$key]=$value;
	}//fin del foreach
	*/
?>		