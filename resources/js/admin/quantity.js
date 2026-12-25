import { $, on } from "../utils";

const changeQuantity = (step) => {
    const input = $("#quantity");
    input.value = Math.max(0, parseInt(input.value) + step);
};

on("click", ".quantity-right-plus", () => changeQuantity(1));
on("click", ".quantity-left-minus", () => changeQuantity(-1));
