import { createSSRApp, h } from "vue";
import { renderToString } from "@vue/server-renderer";
import { createInertiaApp } from "@inertiajs/vue3";
import createServer from "@inertiajs/vue3/server";
//#region node_modules/laravel-vite-plugin/inertia-helpers/index.js
async function resolvePageComponent(path, pages) {
	for (const p of Array.isArray(path) ? path : [path]) {
		const page = pages[p];
		if (typeof page === "undefined") continue;
		return typeof page === "function" ? page() : page;
	}
	throw new Error(`Page not found: ${path}`);
}
//#endregion
//#region resources/js/ssr.js
createServer((page) => createInertiaApp({
	page,
	render: renderToString,
	title: (title) => title ? `${title} — GrillVibes Admin` : "GrillVibes Admin",
	resolve: (name) => resolvePageComponent(`./pages/${name}.vue`, /* #__PURE__ */ Object.assign({
		"./pages/AboutPage.vue": () => import("./assets/AboutPage-DEUHZyse.js"),
		"./pages/AdminDashboardPage.vue": () => import("./assets/AdminDashboardPage-CMsHRW5G.js"),
		"./pages/AdminLoginPage.vue": () => import("./assets/AdminLoginPage-Dt-jnN_3.js"),
		"./pages/Blog.vue": () => import("./assets/Blog-yGY0NJPz.js"),
		"./pages/Branches.vue": () => import("./assets/Branches-BI0e-fse.js"),
		"./pages/CRM/Discounts.vue": () => import("./assets/Discounts-D-TbbUBd.js"),
		"./pages/CRM/Feedback.vue": () => import("./assets/Feedback-BawOILFc.js"),
		"./pages/CRM/Loyalty.vue": () => import("./assets/Loyalty-B4H8L5MX.js"),
		"./pages/CRM/PromoCodes.vue": () => import("./assets/PromoCodes-CJFGLz6o.js"),
		"./pages/ChangePassword.vue": () => import("./assets/ChangePassword-DbPBPmO4.js"),
		"./pages/ContactPage.vue": () => import("./assets/ContactPage-CM1Q_jmf.js"),
		"./pages/Customers.vue": () => import("./assets/Customers-DK0H_hAD.js"),
		"./pages/Dashboard.vue": () => import("./assets/Dashboard-x0ZNUaou.js"),
		"./pages/FeaturesPage.vue": () => import("./assets/FeaturesPage-wVsTXPgA.js"),
		"./pages/Finance/Expenses.vue": () => import("./assets/Expenses-DVhuNcxa.js"),
		"./pages/Finance/PettyCash.vue": () => import("./assets/PettyCash-DrQ8lOaJ.js"),
		"./pages/Finance/Vouchers.vue": () => import("./assets/Vouchers-S_XmuCof.js"),
		"./pages/FoodCategories.vue": () => import("./assets/FoodCategories-DNwB9o-q.js"),
		"./pages/FoodItems.vue": () => import("./assets/FoodItems-4A0yd9mr.js"),
		"./pages/ForgotPassword.vue": () => import("./assets/ForgotPassword-C9ypn_rn.js"),
		"./pages/Guest/QRMenu.vue": () => import("./assets/QRMenu-DIvJKtme.js"),
		"./pages/HR/Attendance.vue": () => import("./assets/Attendance-DytPibFF.js"),
		"./pages/HR/AttendancePunch.vue": () => import("./assets/AttendancePunch-BMwS3-Cx.js"),
		"./pages/HR/Designations.vue": () => import("./assets/Designations-5zi-qdiq.js"),
		"./pages/HR/Employees.vue": () => import("./assets/Employees-C5IqK1pP.js"),
		"./pages/HR/Leaves.vue": () => import("./assets/Leaves-C2pzALCH.js"),
		"./pages/HR/Loans.vue": () => import("./assets/Loans-BDiM-zC1.js"),
		"./pages/HR/Overtime.vue": () => import("./assets/Overtime-A7fsh2x5.js"),
		"./pages/HR/Payroll.vue": () => import("./assets/Payroll-CE-iRRIq.js"),
		"./pages/HomePage.vue": () => import("./assets/HomePage-BtF_i9eH.js"),
		"./pages/Inventory/Ingredients.vue": () => import("./assets/Ingredients-ObkFZOQa.js"),
		"./pages/Inventory/Recipes.vue": () => import("./assets/Recipes-D1XO2fRU.js"),
		"./pages/Inventory/Stock.vue": () => import("./assets/Stock-DdLkLhpv.js"),
		"./pages/KDS/Board.vue": () => import("./assets/Board-CGcqpjz8.js"),
		"./pages/KDS/Stations.vue": () => import("./assets/Stations-muaUp-hS.js"),
		"./pages/Login.vue": () => import("./assets/Login-DmpJJd6J.js"),
		"./pages/Maintenance/Assets.vue": () => import("./assets/Assets-DELOtkon.js"),
		"./pages/Maintenance/MaintenanceLogs.vue": () => import("./assets/MaintenanceLogs-Cd9cI166.js"),
		"./pages/Orders.vue": () => import("./assets/Orders-BH3Xbobg.js"),
		"./pages/POS.vue": () => import("./assets/POS-CuxQIo_U.js"),
		"./pages/Places.vue": () => import("./assets/Places-CuB_LHnl.js"),
		"./pages/PricingPage.vue": () => import("./assets/PricingPage-DN3Gr8cc.js"),
		"./pages/Procurement/GoodsReceipts.vue": () => import("./assets/GoodsReceipts-D2eQpi9K.js"),
		"./pages/Procurement/PurchaseOrders.vue": () => import("./assets/PurchaseOrders-BnUqRkhM.js"),
		"./pages/Procurement/Vendors.vue": () => import("./assets/Vendors-BGWnza3_.js"),
		"./pages/ProductPage.vue": () => import("./assets/ProductPage-jld9U1Wu.js"),
		"./pages/Profile.vue": () => import("./assets/Profile-B6lC3MJy.js"),
		"./pages/PublicBlog.vue": () => import("./assets/PublicBlog-mKuZVQy0.js"),
		"./pages/PublicBlogPost.vue": () => import("./assets/PublicBlogPost-DHCqaFI7.js"),
		"./pages/QRCodes.vue": () => import("./assets/QRCodes-AndaLl4U.js"),
		"./pages/Register.vue": () => import("./assets/Register-BFR_9HLY.js"),
		"./pages/Reports/FoodCost.vue": () => import("./assets/FoodCost-ZZPJjSMt.js"),
		"./pages/Reservations/FloorPlan.vue": () => import("./assets/FloorPlan-DWvxSqFT.js"),
		"./pages/Reservations/Index.vue": () => import("./assets/Index-Barl5Nwj.js"),
		"./pages/Roles.vue": () => import("./assets/Roles-B19CgfxT.js"),
		"./pages/Settings.vue": () => import("./assets/Settings-DmrTjbgK.js"),
		"./pages/Users.vue": () => import("./assets/Users-qoPJQDeT.js")
	})),
	setup({ App, props, plugin }) {
		return createSSRApp({ render: () => h(App, props) }).use(plugin);
	}
}));
//#endregion
export {};
