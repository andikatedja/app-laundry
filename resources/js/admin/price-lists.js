import { $, on, request } from "../utils";

on("click", ".btn-ubah-harga", async ({ dataset }) => {
    const url = route("admin.price-lists.update", { priceList: dataset.id });
    $("#updatePriceForm").action = url;
    $("#harga-modal").value = (await request(url)).price;
});

on("click", ".btn-update-cost", async ({ dataset }) => {
    const url = route("admin.service-types.update", {
        serviceType: dataset.id,
    });
    $("#serviceTypeForm").action = url;
    $("#cost-modal").value = (await request(url)).cost;
});
