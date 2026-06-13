<?PHP
require_once "Modelo/SanitizarEntrada.php";
 class ObjProductos{ 
    
    private  $controlError=array();

	 Private $id;
    Private $Codigo;
    Private $Producto;
    Private $Precio;
    Private $Cantidad;

    Private $pdo;
    Private $idp;
    Private $Accion;

	

	Public function __construct($pdo){ 
	
		$this->pdo = $pdo;
		
	} //introduceDatos

	public function setId($id)
	{
		$this->idp = SanitizarEntrada::ValidarEntero($id);
	}

	public function DatosRequeridos(array $datos){


		$this->Codigo = SanitizarEntrada::limpiarXSS($datos["codigo"]);
		$datos["producto"] = SanitizarEntrada::limpiarXSS($datos["producto"]);
    	$this->Producto = SanitizarEntrada::TipoTitulo($datos["producto"]);
    	$this->Precio = $datos["precio"];
    	$this->Cantidad = $datos["cantidad"];
	}

	public function getCodigo(){
		return $this->Codigo;
	}
    public function getCantidad(){
		return $this->Cantidad;
	}
    public function getPrecio(){
		return $this->Precio;
	}
     public function getProducto(){
		return $this->Producto;
	}

	public function getProductById($id)
	{
		return $this->pdo->fetchOne("SELECT * FROM productos WHERE id = :id", [
			':id' => $id
		]);
	}

	public function registrarProductos(){ 
    		
			$data = array(
			"codigo" => "$this->Codigo",
			"producto" => "$this->Producto",
			"precio" => $this->Precio,
         "cantidad" =>$this->Cantidad);
			
			$resultado = $this->pdo->insertSeguro("productos",$data);

			return $resultado;
	}

	public function AllProducts(){ 
    
		  return $this->pdo->Arreglos("SELECT * FROM productos");
			
	}//Listar Productors

	public function actualizarProducto(){

		$dataActualizar = array(
			"codigo" => "$this->Codigo",
			"producto" => "$this->Producto",
			"precio" => $this->Precio,
         "cantidad" =>$this->Cantidad);

   		$condicion = array(
			"id" => $this->idp);

		return $this->pdo->updateSeguro("productos", $dataActualizar, $condicion);
    	
	}//fin de actualizarProductos

	public function eliminarProducto(){
		$condicion = [
			"id" => $this->idp
		];
		return $this->pdo->deleteSeguro("productos", $condicion);
	}

} //fin ValidacionLogin




?>		