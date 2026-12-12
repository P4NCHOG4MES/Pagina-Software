
document.addEventListener("DOMContentLoaded", function() {

const productos = [
    {
        id:"zapatosM-1",
        nombre:"Jordan 1 Retro High OG",
        img:"img/zapatos hombres/(producto1)Jordan 1 Retro High OG.png",
        categoria:{
            nombre:"Calzados M",
            id:"calzados m"
        },
        precio: 170
    },
    {
        id:"zapatosM-2",
        nombre:"Air Jordan 6 Retro",
        img:"img/zapatos hombres/(producto2)Air Jordan 6 Retro.png",
        categoria:{
            nombre:"Calzados M",
            id:"calzados m"
        },
        precio: 150
    }, 
    {
        id:"zapatosM-3",
        nombre:"Chuck classic converse",
        img:"img/zapatos hombres/(producto3)Chuck classic converse.png",
        categoria:{
            nombre:"Calzados M",
            id:"calzados m"
        },
        precio: 75
    },
    {
        id:"zapatosM-4",
        nombre:"Yeezy Boost 700 V2 Cream",
        img:"img/zapatos hombres/(producto4)adidas Yeezy Boost 700 V2 Cream.png",
        categoria:{
            nombre:"Calzados M",
            id:"calzados m"
        },
        precio: 228
    },
    {
        id:"zapatosM-5",
        nombre:"Chuck Taylor all star bajas",
        img:"img/zapatos hombres/(producto5)converse chuck taylor all star bajas.png",
        categoria:{
            nombre:"Calzados M",
            id:"calzados m"
        },
        precio: 63
    },
    {
        id:"zapatosM-6",
        nombre:"Vans Old Skool Bolt Verde",
        img:"img/zapatos hombres/(producto6)Zapatilla Vans Old Skool Bolt Verde.png",
        categoria:{
            nombre:"Calzados M",
            id:"calzados m"
        },
        precio: 46
    },
    {
        id:"zapatosM-7",
        nombre:"Nike Dunk Low Court Púrpura",
        img:"img/zapatos hombres/(producto7)Nike Dunk Low Court Púrpura.png",
        categoria:{
            nombre:"Calzados M",
            id:"calzados m"
        },
        precio: 162
    }, 
    {
        id:"zapatosM-8",
        nombre:"Vans old Skool  negros",
        img:"img/zapatos hombres/(producto8)Vans old Skool  negros.png",
        categoria:{
            nombre:"Calzados M",
            id:"calzados m"
        },
        precio: 75
    },
    {
        id:"zapatosM-9",
        nombre:"Zapatillas ZX 22 BOOST",
        img:"img/zapatos hombres/(producto9)Zapatillas ZX 22 BOOST .png",
        categoria:{
            nombre:"Calzados M",
            id:"calzados m"
        },
        precio: 91
    },
    {
        id:"zapatosM-10",
        nombre:"Tenis Puma X-Ray 2",
        img:"img/zapatos hombres/(producto10)Tenis Puma X-Ray 2 .png",
        categoria:{
            nombre:"Calzados M",
            id:"calzados m"
        },
        precio: 156
    },
    {
        id:"zapatosM-11",
        nombre:"Puma X Staple Slipstream",
        img:"img/zapatos hombres/(producto11)Puma X Staple Slipstream.png",
        categoria:{
            nombre:"Calzados M",
            id:"calzados m"
        },
        precio: 92
    },
    {
        id:"zapatosM-12",
        nombre:"New Balance 550",
        img:"img/zapatos hombres/(producto12)New Balance 550.png",
        categoria:{
            nombre:"Calzados M",
            id:"calzados m"
        },
        precio:150
    },
    {
        id:"zapatosF-1",
        nombre:"Vans Classic Slip-on",
        img:"img/zapatos Mujeres/(producto1f)Vans Classic Slip-on.png",
        categoria:{
            nombre:"Calzados F",
            id:"calzados f"
        },
        precio: 85
    },
     {
        id:"zapatosF-2",
        nombre:"Championes New Balance",
        img:"img/zapatos Mujeres/(producto2f)Championes New Balance.png",
        categoria:{
            nombre:"Calzados F",
            id:"calzados f"
        },
        precio: 119
    },
     {
        id:"zapatosF-3",
        nombre:"Tenis Fila Cafes",
        img:"img/zapatos Mujeres/(producto3f)Tenis Fila Cafes.png",
        categoria:{
            nombre:"Calzados F",
            id:"calzados f"
        },
        precio: 110
    },
     {
        id:"zapatosF-4",
        nombre:"Tenis Fila MB Night Walk",
        img:"img/zapatos Mujeres/(producto4f)Tenis Fila MB Night Walk.png",
        categoria:{
            nombre:"Calzados F",
            id:"calzados f"
        },
        precio: 80
    },
     {
        id:"zapatosF-5",
        nombre:"Tenis Puma Suede",
        img:"img/zapatos Mujeres/(producto5f)Tenis Puma Suede Classic.png",
        categoria:{
            nombre:"Calzados F",
            id:"calzados f"
        },
        precio: 120
    },
     {
        id:"zapatosF-6",
        nombre:"Tenis New Balance 574",
        img:"img/zapatos Mujeres/(producto6f)Tenis New Balance 574.png",
        categoria:{
            nombre:"Calzados F",
            id:"calzados f"
        },
        precio: 71
    },
     {
        id:"zapatosF-7",
        nombre:"Tenis Reebok Classic",
        img:"img/zapatos Mujeres/(producto7f)Tenis Reebok Classic.png",
        categoria:{
            nombre:"Calzados F",
            id:"calzados f"
        },
        precio: 37
    },
     {
        id:"zapatosF-8",
        nombre:"Sportland American",
        img:"img/zapatos Mujeres/(producto8)Sportland American.png",
        categoria:{
            nombre:"Calzados F",
            id:"calzados f"
        },
        precio: 110
    },
     {
        id:"zapatosF-9",
        nombre:"Under Armour Surge 3",
        img:"img/zapatos Mujeres/(producto9f)Under Armour Surge 3.png",
        categoria:{
            nombre:"Calzados F",
            id:"calzados f"
        },
        precio: 120
    },
     {
        id:"zapatosF-10",
        nombre:"Adidas Hp2408",
        img:"img/zapatos Mujeres/(producto10f) Adidas Hp2408.png",
        categoria:{
            nombre:"Calzados F",
            id:"calzados f"
        },
        precio: 68
    },
     {
        id:"zapatosF-11",
        nombre:"Jordan 1 Retro High Black",
        img:"img/zapatos Mujeres/(producto11f)Jordan 1 Retro High Black .png",
        categoria:{
            nombre:"Calzados F",
            id:"calzados f"
        },
        precio: 190
    },
     {
        id:"zapatosF-12",
        nombre:"Zapatillas Forum Low",
        img:"img/zapatos Mujeres/(producto12)Zapatillas Forum Low.png",
        categoria:{
            nombre:"Calzados F",
            id:"calzados f"
        },
        precio: 120
    },
    {
        id:"accesosrios-1",
        nombre:"Calcetines Crew Nike",
        img:"img/accesorios/(producto1a)Calcetines Crew Nike.png",
        categoria:{
            nombre:"Accesorios",
            id:"accesorios"
        },
        precio: 18
    },
    {
        id:"accesosrios-2",
        nombre:"Gorro Nike",
        img:"img/accesorios/(producto2a)Gorro Nike .png",
        categoria:{
            nombre:"Accesorios",
            id:"accesorios"
        },
        precio: 20
    },
    {
        id:"accesosrios-3",
        nombre:"Nike Apex gorro",
        img:"img/accesorios/(producto3a)Nike Apex gorro.png",
        categoria:{
            nombre:"Accesorios",
            id:"accesorios"
        },
        precio: 18
    },{
        id:"accesosrios-4",
        nombre:"Nike Pro Hyperstrong",
        img:"img/accesorios/(producto4a)Nike Pro Hyperstrong.png",
        categoria:{
            nombre:"Accesorios",
            id:"accesorios"
        },
        precio: 20
    },
    {
        id:"accesosrios-5",
        nombre:"Gorra Nike",
        img:"img/accesorios/(producto5a)Gorra Nike.png",
        categoria:{
            nombre:"Accesorios",
            id:"accesorios"
        },
        precio: 10
    },
    {
        id:"accesosrios-6",
        nombre:"Nike hebillas para cordones",
        img:"img/accesorios/(producto6a)Nike hebillas para cordones.png",
        categoria:{
            nombre:"Accesorios",
            id:"accesorios"
        },
        precio: 4
    },
    {
        id:"accesosrios-7",
        nombre:"Borsalino Boina",
        img:"img/accesorios/(producto7a)Borsalino Boina .png",
        categoria:{
            nombre:"Accesorios",
            id:"accesorios"
        },
        precio: 25
    },
    {
        id:"accesosrios-8",
        nombre:"Cangurera Nike",
        img:"img/accesorios/(producto8a)Cangurera Nike.png",
        categoria:{
            nombre:"Accesorios",
            id:"accesorios"
        },
        precio: 16
    }
];

const contenedorProductos = document.querySelector("#contenedor-productos")
const botonesCategorias = document.querySelectorAll(".boton-categoria");
const tituloPrincipal = document.querySelector("#titulo-principal");
let botonAgregar = document.querySelectorAll(".producto-agregar");
const numero =document.querySelector("#numero");

function cargarProductos(productosElegidos) {

    contenedorProductos.innerHTML = "";

    productosElegidos.forEach(producto => {
        
        const div = document.createElement("div");
        div.classList.add("producto");
        div.innerHTML = ` 
        <img class="producto-imagen" src="${producto.img}" alt="${producto.nombre}">
        <div class="producto-detalles">
                <h3 class="producto-nombre">${producto.nombre}</h3>
                <p class="producto-precio">$${producto.precio}</p>
            <button class="producto-agregar" id="${producto.id}">Agregar</button>
</div>

        
        `;
        
        contenedorProductos.append(div);

    })
    actualizarbotonesAgregar();
}

cargarProductos(productos);

botonesCategorias.forEach(boton=>{
    boton.addEventListener("click",(e)=>{
        botonesCategorias.forEach(boton=> boton.classList.remove("active"));
        e.currentTarget.classList.add("active")
        
        if(e.currentTarget.id !="todos") {
            const productoCategoria = productos.find(producto=>producto.categoria.id ===e.currentTarget.id);

            tituloPrincipal.innerText = productoCategoria.categoria.nombre;

            const productosBoton = productos.filter(producto =>producto.categoria.id === e.currentTarget.id);
            cargarProductos(productosBoton);
    } else{
        tituloPrincipal.innerText = "Todos los productos";
       cargarProductos(productos)
    }
    });

    });

    function actualizarbotonesAgregar() {
        botonAgregar = document.querySelectorAll(".producto-agregar");
    
        botonAgregar.forEach(boton => {
            boton.addEventListener("click", agregarAlcarrito);
        });
    }
    
    let productosEncarrito;
    let productosEncarritoLS = localStorage.getItem("productos-en-carrito");
    if(productosEncarritoLS) {
         productosEncarrito = JSON.parse(productosEncarritoLS);
         actualizarNumero();
    }else{
        productosEncarrito=[];
    }

    function agregarAlcarrito(e) {
        const idboton = e.currentTarget.id; 
        const productoAgregado = productos.find(producto => producto.id === idboton); 
        if(productosEncarrito.some(producto => producto.id === idboton)){
            const index =productosEncarrito.findIndex(producto=>producto.id === idboton);
            productosEncarrito[index].cantidad++;
        }
        else{
            productoAgregado.cantidad = 1;
            productosEncarrito.push(productoAgregado);
        }
        actualizarNumero();

        localStorage.setItem("productos-en-carrito",JSON.stringify(productosEncarrito));
        }
        
    
        function actualizarNumero() {
            let Nuevonumero = productosEncarrito.reduce((acc, producto) => acc + producto.cantidad, 0);
            numero .innerText = Nuevonumero;
        };

});