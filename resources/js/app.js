// jQuery ($) and Ziggy (route) are globals from classic scripts in the layouts,
// which always run before this module.
$.ajaxSetup({
    headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    },
});

import "./complaint-suggestions";
import "./payment";
import "./price-lists";
import "./profile";
import "./quantity";
import "./transactions";
import "./vouchers";
