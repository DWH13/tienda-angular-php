import { Component, signal } from '@angular/core';
import { ActivatedRoute, RouterLink } from '@angular/router';
import { Manga } from '../model/manga';
import { ServicioTienda } from '../servicio-tienda';

@Component({
  imports: [RouterLink],
  selector: 'app-manga-detalles',
  styleUrl: './manga-detalles.css',
  templateUrl: './manga-detalles.html',
})
export class MangaDetalles {

  manga = signal<Manga>(new Manga());

  constructor(private servicioTienda: ServicioTienda, private activatedRoute: ActivatedRoute) {}

  ngOnInit() {
    // Recoge el id de la dirección: manga-detalles/40 → 40
    const id = Number(this.activatedRoute.snapshot.paramMap.get("id"));
    this.servicioTienda.obtenerMangaPorId(id).subscribe(res => this.manga.set(res));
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