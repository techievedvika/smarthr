
(function () {
    const backendAssets = `${window.location.origin}/backend_assets`;

    const themeSettings = `
        <div class="sidebar-contact">
            <div class="toggle-theme"
                 data-bs-toggle="offcanvas"
                 data-bs-target="#theme-setting">
                <i class="fa fa-cog fa-spin"></i>
            </div>
        </div>

        <div class="sidebar-themesettings offcanvas offcanvas-end"
             id="theme-setting">

            <div class="offcanvas-header d-flex align-items-center justify-content-between bg-dark">
                <div>
                    <h3 class="mb-1 text-white">Appearance</h3>
                    <p class="text-light mb-0">Customize your workspace</p>
                </div>

                <a href="#" class="custom-btn-close"
                   data-bs-dismiss="offcanvas">
                    <i class="ti ti-x"></i>
                </a>
            </div>

            <div class="themesettings-inner offcanvas-body">

                <!-- COLOR MODE -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button text-dark fs-16"
                                data-bs-toggle="collapse"
                                data-bs-target="#modesetting">
                            Color Mode
                        </button>
                    </h2>

                    <div id="modesetting" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="row gx-3">
                                <div class="col-6">
                                    <div class="theme-mode">
                                        <input type="radio" name="theme"
                                               id="lightTheme" value="light">
                                        <label for="lightTheme"
                                               class="p-2 rounded fw-medium w-100">
                                            <i class="ti ti-sun-filled me-2"></i>
                                            Light Mode
                                        </label>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="theme-mode">
                                        <input type="radio" name="theme"
                                               id="darkTheme" value="dark">
                                        <label for="darkTheme"
                                               class="p-2 rounded fw-medium w-100">
                                            <i class="ti ti-moon-filled me-2"></i>
                                            Dark Mode
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- LAYOUT -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button text-dark fs-16"
                                data-bs-toggle="collapse"
                                data-bs-target="#layoutsetting">
                            Layout
                        </button>
                    </h2>

                    <div id="layoutsetting" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="row gx-3">

                                <div class="col-4">
                                    <div class="theme-layout mb-3">
                                        <input type="radio" name="LayoutTheme"
                                               id="defaultLayout" value="default">
                                        <label for="defaultLayout">
                                            <span class="d-block mb-2 layout-img">
                                                <img src="${backendAssets}/img/theme/default.svg" alt="Default">
                                            </span>
                                            <span class="layout-type">Default</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="col-4">
                                    <div class="theme-layout mb-3">
                                        <input type="radio" name="LayoutTheme"
                                               id="miniLayout" value="mini">
                                        <label for="miniLayout">
                                            <span class="d-block mb-2 layout-img">
                                                <img src="${backendAssets}/img/theme/mini.svg" alt="Mini">
                                            </span>
                                            <span class="layout-type">Mini</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="col-4">
                                    <div class="theme-layout mb-3">
                                        <input type="radio" name="LayoutTheme"
                                               id="horizontalLayout" value="horizontal">
                                        <label for="horizontalLayout">
                                            <span class="d-block mb-2 layout-img">
                                                <img src="${backendAssets}/img/theme/horizontal.svg" alt="Horizontal">
                                            </span>
                                            <span class="layout-type">Horizontal</span>
                                        </label>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- LAYOUT WIDTH -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button text-dark fs-16"
                                data-bs-toggle="collapse"
                                data-bs-target="#widthsetting">
                            Layout Width
                        </button>
                    </h2>

                    <div id="widthsetting" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="d-flex align-items-center">
                                <div class="theme-width m-1 me-2">
                                    <input type="radio" name="width"
                                           id="fluidWidth" value="fluid">
                                    <label for="fluidWidth" class="d-block rounded fs-12">
                                        Fluid Layout
                                    </label>
                                </div>

                                <div class="theme-width m-1">
                                    <input type="radio" name="width"
                                           id="boxWidth" value="box">
                                    <label for="boxWidth" class="d-block rounded fs-12">
                                        Boxed Layout
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD STYLE -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button text-dark fs-16"
                                data-bs-toggle="collapse"
                                data-bs-target="#cardsetting">
                            Card Style
                        </button>
                    </h2>

                    <div id="cardsetting" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="row gx-3">

                                <div class="col-6">
                                    <div class="theme-layout mb-3">
                                        <input type="radio" name="card"
                                               id="borderedCard" value="bordered">
                                        <label for="borderedCard">
                                            <span class="d-block mb-2 layout-img">
                                                <img src="${backendAssets}/img/theme/bordered.svg" alt="Bordered">
                                            </span>
                                            <span class="layout-type">Bordered</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="theme-layout mb-3">
                                        <input type="radio" name="card"
                                               id="shadowCard" value="shadow">
                                        <label for="shadowCard">
                                            <span class="d-block mb-2 layout-img">
                                                <img src="${backendAssets}/img/theme/shadow.svg" alt="Shadow">
                                            </span>
                                            <span class="layout-type">Shadow</span>
                                        </label>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- SIDEBAR COLOR -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button text-dark fs-16"
                                data-bs-toggle="collapse"
                                data-bs-target="#sidebarsetting">
                            Sidebar Color
                        </button>
                    </h2>

                    <div id="sidebarsetting" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="d-flex align-items-center gap-3">

                                <div class="theme-colorselect">
                                    <input type="radio" name="sidebar"
                                           id="lightSidebar" value="light">
                                    <label for="lightSidebar" class="rounded"></label>
                                </div>

                                <div class="theme-colorselect">
                                    <input type="radio" name="sidebar"
                                           id="darkgreenSidebar" value="darkgreen">
                                    <label for="darkgreenSidebar"
                                           class="rounded bg-darkgreen"></label>
                                </div>

                                <div class="theme-colorselect">
                                    <input type="radio" name="sidebar"
                                           id="nightblueSidebar" value="nightblue">
                                    <label for="nightblueSidebar"
                                           class="rounded bg-nightblue"></label>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- TOPBAR COLOR -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button text-dark fs-16"
                                data-bs-toggle="collapse"
                                data-bs-target="#topbarsetting">
                            Topbar Color
                        </button>
                    </h2>

                    <div id="topbarsetting" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="d-flex align-items-center flex-wrap gap-3">

                                <div class="theme-colorselect">
                                    <input type="radio" name="topbar"
                                           id="whiteTopbar" value="white">
                                    <label for="whiteTopbar" class="white-topbar"></label>
                                </div>

                                <div class="theme-colorselect">
                                    <input type="radio" name="topbar"
                                           id="darkaquaTopbar" value="darkaqua">
                                    <label for="darkaquaTopbar" class="darkaqua-topbar"></label>
                                </div>

                                <div class="theme-colorselect">
                                    <input type="radio" name="topbar"
                                           id="orangeGradientTopbar" value="orangegradient">
                                    <label for="orangeGradientTopbar"
                                           class="orange-gradient-topbar"></label>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- THEME COLORS -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button text-dark fs-16"
                                data-bs-toggle="collapse"
                                data-bs-target="#colorsetting">
                            Theme Colors
                        </button>
                    </h2>

                    <div id="colorsetting" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="d-flex align-items-center flex-wrap gap-3">

                                <div class="theme-colorsset">
                                    <input type="radio" name="color"
                                           id="primaryColor" value="primary">
                                    <label for="primaryColor" class="primary-clr"></label>
                                </div>

                                <div class="theme-colorsset">
                                    <input type="radio" name="color"
                                           id="brightblueColor" value="brightblue">
                                    <label for="brightblueColor" class="brightblue-clr"></label>
                                </div>

                                <div class="theme-colorsset">
                                    <input type="radio" name="color"
                                           id="lunargreenColor" value="lunargreen">
                                    <label for="lunargreenColor" class="lunargreen-clr"></label>
                                </div>

                                <div class="theme-colorsset">
                                    <input type="radio" name="color"
                                           id="lavaredColor" value="lavared">
                                    <label for="lavaredColor" class="lavared-clr"></label>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- SIDEBAR SIZE -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button text-dark fs-16"
                                data-bs-toggle="collapse"
                                data-bs-target="#sizesetting">
                            Sidebar Size
                        </button>
                    </h2>

                    <div id="sizesetting" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="row gx-3">

                                <div class="col-6">
                                    <div class="theme-layout mb-3">
                                        <input type="radio" name="size"
                                               id="defaultSize" value="default">
                                        <label for="defaultSize">
                                            <span class="d-block mb-2 layout-img">
                                                <img src="${backendAssets}/img/theme/default.svg" alt="Default">
                                            </span>
                                            <span class="layout-type">Default</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="theme-layout mb-3">
                                        <input type="radio" name="size"
                                               id="compactSize" value="compact">
                                        <label for="compactSize">
                                            <span class="d-block mb-2 layout-img">
                                                <img src="${backendAssets}/img/theme/compact.svg" alt="Compact">
                                            </span>
                                            <span class="layout-type">Compact</span>
                                        </label>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="p-3 pt-0">
                <div class="row gx-3">
                    <div class="col-6"></div>
                    <div class="col-6">
                        <button type="button" id="resetbutton"
                                class="btn btn-light w-100">
                            <i class="ti ti-restore me-1"></i> Reset
                        </button>
                    </div>
                </div>
            </div>

        </div>
    `;

    document.addEventListener("DOMContentLoaded", function () {

        // Add theme settings panel
        document.body.insertAdjacentHTML("beforeend", themeSettings);

        // Allowed values and defaults
        const settings = {
            theme: ["light", "dark"],
            sidebarTheme: ["light", "darkgreen", "nightblue"],
            color: ["primary", "brightblue", "lunargreen", "lavared"],
            layout: ["default", "mini", "horizontal"],
            topbar: ["white", "darkaqua", "orangegradient"],
            card: ["bordered", "shadow"],
            size: ["default", "compact"],
            width: ["fluid", "box"]
        };

        const defaults = {
            theme: "light",
            sidebarTheme: "light",
            color: "primary",
            layout: "default",
            topbar: "white",
            card: "bordered",
            size: "default",
            width: "fluid"
        };

        // Get valid saved value or fallback to default
        function getSetting(key) {
            const savedValue = localStorage.getItem(key);

            return settings[key].includes(savedValue)
                ? savedValue
                : defaults[key];
        }

        // Apply settings to the page
        function applyTheme() {

            const theme = getSetting("theme");
            const sidebarTheme = getSetting("sidebarTheme");
            const color = getSetting("color");
            const layout = getSetting("layout");
            const topbar = getSetting("topbar");
            const card = getSetting("card");
            const size = getSetting("size");
            const width = getSetting("width");

            const html = document.documentElement;
            const body = document.body;

            html.setAttribute("data-theme", theme);
            html.setAttribute("data-sidebar", sidebarTheme);
            html.setAttribute("data-color", color);
            html.setAttribute("data-layout", layout);
            html.setAttribute("data-topbar", topbar);
            html.setAttribute("data-card", card);
            html.setAttribute("data-size", size);
            html.setAttribute("data-width", width);

            // Layout classes
            body.classList.remove(
                "mini-sidebar",
                "menu-horizontal",
                "expand-menu",
                "layout-box-mode"
            );

            if (layout === "mini") {
                body.classList.add("mini-sidebar");
            }

            if (layout === "horizontal") {
                body.classList.add("menu-horizontal");
            }

            // Sidebar size
            if (size === "compact") {
                body.classList.add("mini-sidebar");
            }

            // Layout width
            if (width === "box") {
                body.classList.add("layout-box-mode");

                if (layout !== "horizontal") {
                    body.classList.add("mini-sidebar");
                }
            }

            // Save values
            Object.keys(settings).forEach(function (key) {
                const storageKey = key === "sidebarTheme"
                    ? "sidebarTheme"
                    : key;

                const value = {
                    theme,
                    sidebarTheme,
                    color,
                    layout,
                    topbar,
                    card,
                    size,
                    width
                }[key];

                localStorage.setItem(storageKey, value);
            });

            // Select matching radio buttons
            document.querySelectorAll(
                '#theme-setting input[type="radio"]'
            ).forEach(function (radio) {
                radio.checked = false;
            });

            const radioValues = {
                theme: theme,
                sidebar: sidebarTheme,
                color: color,
                LayoutTheme: layout,
                topbar: topbar,
                card: card,
                size: size,
                width: width
            };

            Object.keys(radioValues).forEach(function (name) {
                const radio = document.querySelector(
                    `#theme-setting input[name="${name}"][value="${radioValues[name]}"]`
                );

                if (radio) {
                    radio.checked = true;
                }
            });
        }

        // Handle user changes
        document.querySelectorAll(
            '#theme-setting input[type="radio"]'
        ).forEach(function (radio) {

            radio.addEventListener("change", function () {

                const name = this.name;
                const value = this.value;

                const storageKey = {
                    theme: "theme",
                    sidebar: "sidebarTheme",
                    color: "color",
                    LayoutTheme: "layout",
                    topbar: "topbar",
                    card: "card",
                    size: "size",
                    width: "width"
                }[name];

                if (!storageKey) {
                    return;
                }

                localStorage.setItem(storageKey, value);

                applyTheme();
            });
        });

        // Reset settings
        document.getElementById("resetbutton").addEventListener("click", function () {

            Object.keys(defaults).forEach(function (key) {
                localStorage.setItem(key, defaults[key]);
            });

            applyTheme();
        });

        // Initial theme setup
        applyTheme();

    });

})();
