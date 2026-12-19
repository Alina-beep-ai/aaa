// Синхронная загрузка всех данных при загрузке
window.onload = function() {
    var allProducts = [];
    for (var i = 1; i <= 6; i++) {
        var xhr = new XMLHttpRequest();
        xhr.open('GET', '/variant-2-techshop/api/product.php?id=' + i, false);
        xhr.send();
        if (xhr.status === 200) {
            allProducts.push(JSON.parse(xhr.responseText));
        }
    }
    console.log('Загружено товаров:', allProducts.length);
};

function addToCart(id) {
    // Синхронный XHR — блокирует UI
    var xhr = new XMLHttpRequest();
    xhr.open('POST', '/variant-2-techshop/api/cart.php', false);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.send('id=' + id);
    alert('Товар добавлен в корзину!');
}