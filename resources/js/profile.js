import { $, on } from "./utils";

on("change", "#foto_profil", (input) => {
    if (input.files[0]) {
        $("#profil_preview").src = URL.createObjectURL(input.files[0]);
    }
});
