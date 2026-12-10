import { Component } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { Router } from '@angular/router';
import { PedidoUsuario } from '../model/pedidoUsuario';
import { ServicioTienda } from '../servicio-tienda';

@Component({
  imports: [FormsModule],
  selector: 'app-pedido',
  styleUrl: './pedido.css',
  templateUrl: './pedido.html',
})
export class Pedido {

  pedidoUsuario = new PedidoUsuario();

  constructor(private servicioTienda: ServicioTienda, private router: Router) {}

  registrarPedido() {
    this.servicioTienda.registrarPedido(this.pedidoUsuario).subscribe(res => {
      alert(res);
      this.router.navigate(["mangas"]);
    });
  }
}