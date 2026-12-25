import "./site";
import { initialize } from "admin-lte";
import DataTable from "datatables.net-bs5";
import "datatables.net-responsive-bs5";
import "./profile";
import "./admin/complaint-suggestions";
import "./admin/payment";
import "./admin/price-lists";
import "./admin/quantity";
import "./admin/transactions";
import "./admin/vouchers";

initialize();

// Per-table options come from data-* attributes, e.g. data-paging="false".
new DataTable(".datatable", { responsive: true });
