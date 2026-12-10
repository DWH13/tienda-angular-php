import { Manga } from "./manga";

//necesario para listar los productos con su cantidad en el carrito
export class ProductoCarrito {
    producto: Manga = {} as Manga;
    cantidad: number = 1; 
}