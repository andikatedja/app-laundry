import { $, on, request } from "../utils";

let currentId = null;

on("click", ".lihat-isi", async ({ dataset }) => {
    currentId = dataset.id;
    const { body } = await request(
        route("admin.complaint-suggestions.show", {
            complaintSuggestion: currentId,
        }),
    );
    $("#isi-aduan").value = body;
    $("#balas").disabled = false;
    $("#balas").value = "";
});

on("click", "#btn-kirim-balasan", async () => {
    if (!currentId) return;

    await request(
        route("admin.complaint-suggestions.update", {
            complaintSuggestion: currentId,
        }),
        "PATCH",
        { reply: $("#balas").value },
    );
    alert("Balasan berhasil dikirim");
    location.reload();
});
