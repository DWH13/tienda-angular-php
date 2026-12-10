import { Routes } from '@angular/router';
import { Mangas } from './mangas/mangas';
import { MangaDetalles } from './manga-detalles/manga-detalles';
import { Pedido } from './pedido/pedido';
import { Carrito } from './carrito/carrito';

export const routes: Routes = [
    {path : "mangas", component: Mangas},
    {path : "manga-detalles/:id", component: MangaDetalles},
    {path : "pedido", component: Pedido},
    {path : "carrito", component: Carrito},
];
