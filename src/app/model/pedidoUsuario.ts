export class PedidoUsuario {
    // Datos de envío
    nombre_completo: string = "";
    direccion: string = "";
    telefono: string = "";
    codigo_postal: string = "";
    // Datos de pago
    tipo_tarjeta: string = "Visa";
    numero_tarjeta: string = "";
    titular_tarjeta: string = "";
    fecha_caducidad: string = "";
}