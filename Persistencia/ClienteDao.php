
<?php

require_once __DIR__ . '/../Configuracion/Database.php';
require_once __DIR__ . '/../Modelo/Cliente.php';

class ClienteDao
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = Database::getConexion();
    }

    // Registrar cliente
    public function registrar(Cliente $cliente)
    {
        $sql = "INSERT INTO clientes
                (nombre, telefono, correo, estado)
                VALUES (?, ?, ?, ?)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            $cliente->getNombre(),
            $cliente->getTelefono(),
            $cliente->getCorreo(),
            $cliente->getEstado()
        ]);
    }

    // Consultar todos los clientes
    public function consultarTodos()
    {
        $sql = "SELECT * FROM clientes
                ORDER BY id_cliente DESC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll();
    }

    // Consultar clientes activos
    public function consultarActivos()
    {
        $sql = "SELECT * FROM clientes
                WHERE estado = 1
                ORDER BY nombre";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll();
    }

    // Buscar cliente por ID
    public function buscarPorId($idCliente)
    {
        $sql = "SELECT * FROM clientes
                WHERE id_cliente = ?";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$idCliente]);

        return $consulta->fetch();
    }

    // Modificar cliente
    public function modificar(Cliente $cliente)
    {
        $sql = "UPDATE clientes
                SET nombre = ?,
                    telefono = ?,
                    correo = ?
                WHERE id_cliente = ?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            $cliente->getNombre(),
            $cliente->getTelefono(),
            $cliente->getCorreo(),
            $cliente->getIdCliente()
        ]);
    }

    // Baja logica
    public function desactivar($idCliente)
    {
        $sql = "UPDATE clientes
                SET estado = 0
                WHERE id_cliente = ?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([$idCliente]);
    }

    // Reactivar cliente
    public function reactivar($idCliente)
    {
        $sql = "UPDATE clientes
                SET estado = 1
                WHERE id_cliente = ?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([$idCliente]);
    }
}