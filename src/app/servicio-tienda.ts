import { HttpClient } from '@angular/common/http';
import { inject, Service } from '@angular/core';
import { Observable } from 'rxjs';
import { Manga } from './model/manga';
import { ProductoCarrito } from './model/productoCarrito';
import { PedidoUsuario } from './model/pedidoUsuario';

@Service()
export class ServicioTienda {

    ruta_server_local = "/server/"
    ruta_server_hosting = "/tienda-angular-php/server/"
    ruta_server = this.ruta_server_local
    private http = inject(HttpClient);

    obtenerMangas(): Observable<Manga[]> {
        return this.http.get<Manga[]>(this.ruta_server + "rest/obtener-mangas.php")
    }

    obtenerProductosCarrito(): Observable<ProductoCarrito[]> {
        return this.http.get<ProductoCarrito[]>(this.ruta_server + "rest/obtener-productos-carrito.php")
    }

    agregarProductoCarrito(id: number, cantidad: number): Observable<any> {
        return this.http.post<any>(this.ruta_server + "rest/agregar-producto-carrito.php",
            {
                "id": id,
                "cantidad": cantidad
            }
        );
    }

    borrarProductoCarrito(id: number) {
        return this.http.get(this.ruta_server + "rest/borrar-producto-carrito.php?id=" + id);
    }

    registrarPedido(pedidoUsuario: PedidoUsuario) {
        return this.http.post<string>(this.ruta_server + "rest/registrar-pedido.php", pedidoUsuario);
    }

    obtenerMangaPorId(id: number): Observable<Manga> {
        return this.http.get<Manga>(this.ruta_server + "rest/obtener-manga-por-id.php?id=" + id);
    }

    vaciarCarrito() {
        return this.http.get(this.ruta_server + "rest/borrar-carrito.php");
    }

    actualizarCantidadProductoCarrito(id: number, cantidad: number) {
        return this.http.post(this.ruta_server + "rest/actualizar-cantidad-producto-carrito.php",
            {
                "id": id,
                "cantidad": cantidad
            }
        );
    }

}
