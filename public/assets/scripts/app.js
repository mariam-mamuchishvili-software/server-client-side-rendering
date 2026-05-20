const { products } = database;

const beautyRowElement = document.querySelector(`.row[data-category='beauty']`);

const furnitureRowElement = document.querySelector(
    `.row[data-category='furniture']`,
);

const beautyProductsLayout = products
    .filter((product) => product.category === "beauty")
    .map((product) => ProductComponent(product))
    .map(
        (product) => `<div class="col" data-category="beauty">${product}</div>`,
    )
    .join("");

// const beautyProductsLayout = products
//     .filter((product) => product.category === "beauty")
//     .map((product) => ProductComponent(product))
//     .map((product) =>
//         createHtmlTag("div", ["col"], [["data-category", "beauty"]], product),
//     )
//     .join("");

render(beautyRowElement, beautyProductsLayout);
