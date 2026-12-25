import { $, on, request } from "../utils";

on("click", ".btn-detail", async ({ dataset }) => {
    const transaction = await request(
        route("admin.transactions.show", { transaction: dataset.id }),
    );

    $("#id-transaksi-detail").textContent = transaction.id;
    $("#service-type").textContent = transaction.service_type.name;
    $("#payment-amount").textContent = transaction.payment_amount;

    const rows = transaction.transaction_details.map((detail, index) => {
        const row = document.createElement("tr");
        [
            index + 1,
            detail.price_list.item.name,
            detail.price_list.service.name,
            detail.price_list.category.name,
            detail.quantity,
            detail.price,
            detail.sub_total,
        ].forEach((value) => (row.insertCell().textContent = value));
        return row;
    });
    $("#tbl-ajax").replaceChildren(...rows);
});

on("change", ".select-status", async (select) => {
    if (!confirm("Apakah anda yakin mengubah status transaksi ini?")) {
        select.value = select.dataset.val;
        return;
    }

    await request(
        route("admin.transactions.update", { transaction: select.dataset.id }),
        "PATCH",
        { val: select.value },
    );
    location.reload();
});

on("change", "#report-year", async (select) => {
    const months = await request(route("admin.reports.get-month"), "POST", {
        year: select.value,
    });
    $("#bulan").replaceChildren(
        ...months.map(({ Bulan }) => new Option(Bulan, Bulan)),
    );
    $("#btn-cetak").classList.remove("d-none");
});
