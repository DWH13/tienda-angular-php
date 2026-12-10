import { Component, signal, Signal } from '@angular/core';
import { ServicioTienda } from '../servicio-tienda';
import { Manga } from '../model/manga';
import { Router } from '@angular/router';

@Component({
  imports: [],
  selector: 'app-mangas',
  styleUrl: './mangas.css',
  templateUrl: './mangas.html',
})
export class Mangas {

  mangas = signal<Manga[]>([])

  constructor(private servicioTienda: ServicioTienda, private router: Router) { }

  verDetalles(id: number) {
    this.router.navigate(["manga-detalles", id]);
  }

  ngOnInit() {
    this.servicioTienda.obtenerMangas().subscribe(res => this.listarMangas(res))
  }

  listarMangas(res: Manga[]): void {
    //codigo para mostrac:\Users\dmoro\Downloads\proxy.conf.jsonr los mangas
    //alert("mangas recibidos, mira la consola")
    console.log(res)
    this.mangas.set(res) // asigna los mangas recibidos
  }

  agregarAlCarrito(id: number, cantidad: number) {
    this.servicioTienda.agregarProductoCarrito(id, cantidad).subscribe(res => this.respuestaCarrito(res));
  }

  respuestaCarrito(res: any) {
    alert(res)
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
