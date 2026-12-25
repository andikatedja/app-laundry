import { $, on } from "../utils";

const total = () => {
    const { potong } = $("#voucher").selectedOptions[0].dataset;
    const { typeCost } = $("#service-type").selectedOptions[0].dataset;

    // Same order as the server: the voucher never pays for the service cost.
    return (
        Math.max(0, Number($("#sub-total").value) - Number(potong)) +
        Number(typeCost ?? 0)
    );
};

const refresh = () => {
    $("#total-harga").value = total();
    $("#kembalian").textContent = $("#input-bayar").value - total();
};

on("change", "#voucher, #service-type", refresh);
on("input", "#input-bayar", refresh);

on("click", "#btn-simpan", (button, event) => {
    const paid = $("#input-bayar").value;
    if (paid === "" || Number(paid) < total()) {
        event.preventDefault();
        alert("Pembayaran kurang!");
    }
});
