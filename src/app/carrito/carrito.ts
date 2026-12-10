import { Component, signal } from '@angular/core';
import { Router } from '@angular/router';
import { ProductoCarrito } from '../model/productoCarrito';
import { ServicioTienda } from '../servicio-tienda';

@Component({
  imports: [],
  selector: 'app-carrito',
  styleUrl: './carrito.css',
  templateUrl: './carrito.html',
})
export class Carrito {

  productosCarrito = signal<ProductoCarrito[]>([])

  constructor(private servicioTienda: ServicioTienda, private router: Router) { }

  ngOnInit() {
    this.listarProductosCarrito()
  }

  listarProductosCarrito() {
    this.servicioTienda.obtenerProductosCarrito().subscribe(res => this.productosCarrito.set(res))
  }

  borrarProducto(id: number) {
    this.servicioTienda.borrarProductoCarrito(id).subscribe(() => this.listarProductosCarrito());
  }

  cambiarCantidad(id: number, cantidad: number) {
    if (cantidad < 1) {
      return;
    }
    this.servicioTienda.actualizarCantidadProductoCarrito(id, cantidad)
      .subscribe(() => this.listarProductosCarrito());
  }

  vaciarCarrito() {
    if (!confirm("¿Seguro que quieres vaciar el carrito?")) {
      return;
    }
    this.servicioTienda.vaciarCarrito().subscribe(() => this.router.navigate(["mangas"]));
  }

  realizarPedido() {
    if (this.productosCarrito().length === 0) {
      alert("Añade al menos un producto al carrito para hacer un pedido");
      return;
    }
    this.router.navigate(["pedido"]);
  }

  siguiente(foto: HTMLImageElement, id: number) {
    let n = parseInt(foto.src.split('_').pop()!);
    n = n + 1;
    if (n > 3) {
      n = 1;
    }
    foto.src = 'server/imagenes/' + id + '_' + n + '.jpg';
  }

  anterior(foto: HTMLImageElement, id: number) {
    let n = parseInt(foto.src.split('_').pop()!);
    n = n - 1;
    if (n < 1) {
      n = 3;
    }
    foto.src = 'server/imagenes/' + id + '_' + n + '.jpg';
  }

}