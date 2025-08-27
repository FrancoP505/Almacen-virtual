function sortItems() {
    const filter = document.getElementById('filter').value;
    const productList = document.getElementById('product-list');
    const items = Array.from(productList.children);

    if (filter === 'category') {
        items.sort((a, b) => a.dataset.category.localeCompare(b.dataset.category));
    } else if (filter === 'price-desc' || filter === 'defaut') {
        items.sort((a, b) => b.dataset.price - a.dataset.price);
    } else if (filter === 'price-asc') {
        items.sort((a, b) => a.dataset.price - b.dataset.price);
    }

    productList.innerHTML = '';
    items.forEach(item => productList.appendChild(item));
}