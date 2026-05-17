let editId = null;

// LOAD
function loadProducts() {

    fetch("api/get_products.php")
    .then(res => res.json())
    .then(data => {

        let table = document.getElementById("productsTable");
        table.innerHTML = "";

        data.forEach(p => {

            table.innerHTML += `
            <tr>
                <td>${p.id}</td>
                <td><img src="uploads/${p.image}" width="50"></td>
                <td>${p.name}</td>
                <td>${p.price}</td>
                <td>${p.badge || ''}</td>
                <td>${p.category || ''}</td>
                <td>${p.stock}</td>
                <td>
                    <button onclick="openEdit(${p.id}, '${p.name}', '${p.price}', '${p.badge}', '${p.category}', '${p.stock}')">Edit</button>
                    <button onclick="deleteProduct(${p.id})">Delete</button>
                </td>
            </tr>`;
        });
    });
}

// DELETE
function deleteProduct(id){

    fetch("api/delete_product.php?id="+id)
    .then(()=>loadProducts());
}

// OPEN EDIT
function openEdit(id,name,price,badge,category,stock){

    editId = id;

    document.getElementById("e_name").value = name;
    document.getElementById("e_price").value = price;
    document.getElementById("e_badge").value = badge;
    document.getElementById("e_category").value = category;
    document.getElementById("e_stock").value = stock;

    document.getElementById("editModal").style.display = "flex";
}

// UPDATE
function updateProduct(){

    fetch("api/update_product.php", {
        method:"POST",
        headers:{ "Content-Type":"application/json" },
        body:JSON.stringify({
            id:editId,
            name:document.getElementById("e_name").value,
            price:document.getElementById("e_price").value,
            badge:document.getElementById("e_badge").value,
            category:document.getElementById("e_category").value,
            stock:document.getElementById("e_stock").value
        })
    })
    .then(()=> {
        closeModal();
        loadProducts();
    });
}

// CLOSE
function closeModal(){
    document.getElementById("editModal").style.display = "none";
}