const changeQuantity = (step) => {
    const input = $("#quantity");
    input.val(Math.max(0, parseInt(input.val()) + step));
};

$(document).on("click", ".quantity-right-plus", () => changeQuantity(1));
$(document).on("click", ".quantity-left-minus", () => changeQuantity(-1));
