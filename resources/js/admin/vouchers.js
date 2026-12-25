import { on, request } from "../utils";

on("change", ".aktif-check", async (checkbox) => {
    await request(
        route("admin.vouchers.update", { voucher: checkbox.value }),
        "PATCH",
    );
    alert("Status aktif berhasil diubah!");
});
