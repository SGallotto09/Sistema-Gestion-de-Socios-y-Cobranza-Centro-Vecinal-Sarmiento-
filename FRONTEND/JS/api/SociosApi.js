export class SocioApi {
    async obtenerSocios() {
        const response = await fetch('/Proyecto/BACKEND/controllers/SocioController.php');

        const socios = await response.json();

        return socios;
    }

    async obtenerSociosDadosDeBaja() {
        const response = await fetch('/Proyecto/BACKEND/controllers/SocioController.php?accion=bajas');

        const socios = await response.json();
        if (!response.ok) throw new Error(socios.message || 'No se pudieron cargar los socios dados de baja.');

        return socios;
    }

    async reactivarSocio(id) {
        const response = await fetch('/Proyecto/BACKEND/controllers/SocioController.php', {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id: id
            }),
        });
        const resultado = await response.json();

        if (!response.ok) throw new Error(resultado.message || 'No se pudo reactivar el socio.');

        return resultado;
    }

    async obtenerSociosCobranza() {
        const response = await fetch('/Proyecto/BACKEND/controllers/SocioController.php?accion=cobranza');

        const socios = await response.json();

        if (!response.ok) {
            alert(socios.message);
            return;
        }

        return socios;
    }

    async obtenerCantidadSocios() {
        const response = await fetch('/Proyecto/BACKEND/controllers/SocioController.php?accion=cantidadSocios');

        const cantidadSocios = await response.json()
        
        return cantidadSocios;
    }

    async obtenerSociosPorNombre(_busqueda) {
        const response = await fetch('/Proyecto/BACKEND/controllers/SocioController.php&buscar=' + _busqueda)

        const socios = await response.json();

        return socios;
    }

    async obtenerSociosPorFiltro(_filtro) {
        let filtro = _filtro.toLowerCase();

        if (filtro === 'numero socio') {
            filtro = 'id';
        }

        const response = await fetch(`/Proyecto/BACKEND/controllers/SocioController.php?parametro=${filtro}`)
        
        const socios = await response.json();

        return socios;
    }

    async darDeAltaSocio(_nombre, _apellido, _dni, _telefono, _barrio, _calle, _altura) {
        const response = await fetch('http://localhost/Proyecto/BACKEND/controllers/SocioController.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                nombre: _nombre,
                apellido: _apellido,
                dni: _dni,
                telefono: _telefono,
                barrio: _barrio,
                calle: _calle,
                altura: _altura
            }),
        }) 

        const nuevoSocio = await response.json();

        if (!response.ok) {
            throw new Error(nuevoSocio.message);
        }

        return nuevoSocio;
    }

    async editarSocio(_id, _nombre, _apellido, _dni, _telefono, _barrio, _calle, _altura) {
        const response = await fetch('http://localhost/Proyecto/BACKEND/controllers/SocioController.php', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify ({
                id: _id,
                nombre: _nombre,
                apellido: _apellido,
                dni: _dni,
                telefono: _telefono,
                barrio: _barrio,
                calle: _calle,
                altura: _altura,
            }),
        })

        const socioEditado = await response.json();

        if (!response.ok) {
            throw new Error(socioEditado.message);
        }

        return socioEditado;
    }

    async eliminarSocio(idEliminar) {
        const response = await fetch('http://localhost/Proyecto/BACKEND/controllers/SocioController.php', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id: idEliminar,
            }),
        })

        const socioEliminado = await response.json();

        if (!response.ok) {
            throw new Error(socioEliminado.message);
        }

        return socioEliminado;
    }
}
