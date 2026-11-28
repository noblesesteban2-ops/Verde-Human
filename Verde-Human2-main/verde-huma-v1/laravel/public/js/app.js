
// --- ESTADO GLOBAL DE LA APLICACIÓN ---
let currentReservation = null;
let reservationTimerInterval = null;
let currentUserSession = null;

document.addEventListener("DOMContentLoaded", () => {
    initApp();
});

function initApp() {
    setupNavigation();
    setupAuth();
    setupOfflineStatus(); // HU-002: Indicador Modo offline/online
    setupProducerPanel(); // HU-002: Portal Productor + Compresión
    setupCatalogAndFilters(); // HU-003: Catálogo interactivo & Omnibox
    setupPlanDetails();
    setupInteractiveCalendar(); // HU-004: Calendario y Horarios
    setupCheckoutAndPayments(); // HU-005: Pasarela de pago y Comprobante PDF
    updateUserInterface();
}


/* ==========================================================================
   GESTIÓN DE USUARIOS, ROLES Y ACCESOS
   ========================================================================== */

async function peticionJSON(url, datos = null) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    const opciones = {
        method: datos ? "POST" : "GET",
        credentials: "same-origin",
        headers: { Accept: "application/json" }
    };
    if (csrfToken) opciones.headers["X-CSRF-TOKEN"] = csrfToken;
    if (datos) {
        opciones.headers["Content-Type"] = "application/json";
        opciones.body = JSON.stringify(datos);
    }
    const respuesta = await fetch(url, opciones);
    let resultado;
    try {
        resultado = await respuesta.json();
    } catch {
        throw new Error("El servidor no devolvió una respuesta válida. Comprueba que estás abriendo Verde Human desde localhost.");
    }
    if (!respuesta.ok || !resultado.ok) throw new Error(resultado.mensaje || "Ocurrió un error.");
    return resultado;
}

function guardarSesionInterfaz(usuario) {
    currentUserSession = usuario;
    updateUserInterface(usuario);
}

function setupAuth() {
    const loginModal = document.getElementById("loginModal");
    const registerModal = document.getElementById("registerModal");
    const openLogin = document.getElementById("openLogin");

    openLogin?.addEventListener("click", () => loginModal?.classList.add("active"));
    document.getElementById("closeLogin")?.addEventListener("click", () => loginModal?.classList.remove("active"));
    document.getElementById("closeRegister")?.addEventListener("click", () => registerModal?.classList.remove("active"));

    document.getElementById("openRegister")?.addEventListener("click", (e) => {
        e.preventDefault();
        loginModal?.classList.remove("active");
        registerModal?.classList.add("active");
    });

    document.getElementById("backToLogin")?.addEventListener("click", (e) => {
        e.preventDefault();
        registerModal?.classList.remove("active");
        loginModal?.classList.add("active");
    });

    const registerForm = document.getElementById("registerForm");
    registerForm?.addEventListener("submit", async (e) => {
        e.preventDefault();
        const id_documento = document.getElementById("id_documento")?.value.trim() || "";
        const nombre = document.getElementById("registerName")?.value.trim() || "";
        const apellido = document.getElementById("registerApellido")?.value.trim() || "";
        const correo = document.getElementById("registerEmail")?.value.trim().toLowerCase() || "";
        const contrasena = document.getElementById("registerPassword")?.value || "";
        const confirmacion = document.getElementById("registerPasswordConfirm")?.value || "";
        const terminos = document.getElementById("registerTerms");
        if (contrasena !== confirmacion) {
            alert("Las contraseñas no coinciden.");
            return;
        }
        if (terminos && !terminos.checked) {
            alert("Debes aceptar los términos para crear tu cuenta.");
            return;
        }
        const boton = registerForm.querySelector('button[type="submit"]');
        if (boton) boton.disabled = true;
        try {
            const resultado = await peticionJSON("/include/registrar.php", {
                id_documento, nombre, apellido, correo, contrasena, confirmacion,
                aceptaTerminos: Boolean(terminos?.checked)
            });
            alert(resultado.mensaje);
            registerForm.reset();
            registerModal?.classList.remove("active");
            loginModal?.classList.add("active");
            const campoCorreoLogin = document.getElementById("loginEmail");
            if (campoCorreoLogin) campoCorreoLogin.value = correo;
        } catch (error) {
            alert(error.message);
        } finally {
            if (boton) boton.disabled = false;
        }
    });

    const loginForm = document.getElementById("loginForm");
    loginForm?.addEventListener("submit", async (e) => {
        e.preventDefault();
        const correo = document.getElementById("loginEmail")?.value.trim().toLowerCase() || "";
        const contrasena = document.getElementById("loginPassword")?.value || "";
        const boton = loginForm.querySelector('button[type="submit"]');
        if (boton) boton.disabled = true;
        try {
            const resultado = await peticionJSON("/include/login.php", { correo, contrasena });
            guardarSesionInterfaz(resultado.usuario);
            loginForm.reset();
            loginModal?.classList.remove("active");
            alert(`Bienvenido/a, ${resultado.usuario.name}`);
        } catch (error) {
            alert(error.message);
        } finally {
            if (boton) boton.disabled = false;
        }
    });

    document.getElementById("logoutButton")?.addEventListener("click", async () => {
        try {
            await peticionJSON("/include/cerrar_sesion.php", {});
        } catch (error) {
            console.error(error);
        }
        guardarSesionInterfaz(null);
        if (typeof ocultarSeccionesEspeciales === "function") ocultarSeccionesEspeciales();
        alert("Sesión cerrada.");
    });

    // La cookie de sesión PHP es la única fuente de autenticación persistente.
    peticionJSON("/include/sesion.php")
        .then(resultado => guardarSesionInterfaz(resultado.usuario))
        .catch(error => console.error("No se pudo comprobar la sesión:", error));
}

function updateUserInterface(session = currentUserSession) {
    const openLoginBtn = document.getElementById("openLogin");
    const userMenu = document.getElementById("userMenu");
    const userName = document.getElementById("userName");
    const producerBtn = document.getElementById("producerMenuButton");
    const adminBtn = document.getElementById("adminMenuButton");

    if (session) {
        openLoginBtn?.classList.add("hidden");
        userMenu?.classList.remove("hidden");
        if (userName) userName.textContent = `👤 ${session.name}`;
        const rol = String(session.role || "cliente").toLowerCase();
        if (producerBtn) producerBtn.classList.toggle("hidden", !["campesino", "empleado", "administrador"].includes(rol));
        if (adminBtn) adminBtn.classList.toggle("hidden", rol !== "administrador");
    } else {
        openLoginBtn?.classList.remove("hidden");
        userMenu?.classList.add("hidden");
        producerBtn?.classList.add("hidden");
        adminBtn?.classList.add("hidden");
    }
}


/* ==========================================================================
   CRUD DE USUARIOS (ADMINISTRADOR)
   ========================================================================== */

function cargarUsuariosCRUD() {
    const userCount = document.getElementById("adminUserCount");
    const reservationCount = document.getElementById("adminReservationCount");
    const tbody = document.getElementById("adminUsersTable");
    if (userCount) userCount.textContent = "—";
    if (reservationCount) reservationCount.textContent = "—";
    if (tbody) tbody.innerHTML = '<tr><td colspan="5">Conecta el backend PHP y la base de datos para gestionar usuarios.</td></tr>';
}

function seleccionarUsuario(id) {
    alert("La gestión de usuarios estará disponible al conectar el backend PHP y la base de datos.");
}

function actualizarUsuario() {
    alert("La gestión de usuarios estará disponible al conectar el backend PHP y la base de datos.");
}

function eliminarUsuario(id) {
    alert("La gestión de usuarios estará disponible al conectar el backend PHP y la base de datos.");
}


/* ==========================================================================
  PORTAL DE VISIBILIDAD RURAL Y ADAPTATIVIDAD (OFFLINE/ONLINE)
   ========================================================================== */

function setupOfflineStatus() {
    const statusBox = document.getElementById("connectionStatus");
    const statusText = document.getElementById("connectionText");

    function updateStatus() {
        if (navigator.onLine) {
            statusBox.classList.remove("offline");
            statusText.textContent = "Modo online";
        } else {
            statusBox.classList.add("offline");
            statusText.textContent = "Modo offline (Sin conexión)";
        }
    }

    window.addEventListener("online", updateStatus);
    window.addEventListener("offline", updateStatus);
    updateStatus();
}

function mostrarProductor() {
    ocultarSeccionesEspeciales();
    const panel = document.getElementById("productorPanel");
    panel.classList.remove("hidden");
    panel.scrollIntoView({ behavior: "smooth" });
}

function setupProducerPanel() {
    const imgInput = document.getElementById("producerImage");
    const preview = document.getElementById("imagePreview");

    // COMPRESIÓN DE IMÁGENES EN EL CLIENTE (HU-002)
    if (imgInput) {
        imgInput.addEventListener("change", (e) => {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (evt) => {
                const img = new Image();
                img.onload = () => {
                    const canvas = document.createElement("canvas");
                    const ctx = canvas.getContext("2d");

                    // Redimensionar a máximo 600px de ancho para compresión
                    const maxW = 600;
                    const scale = maxW / img.width;
                    canvas.width = maxW;
                    canvas.height = img.height * scale;

                    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                    const compressedDataUrl = canvas.toDataURL("image/jpeg", 0.7);

                    preview.src = compressedDataUrl;
                    preview.classList.remove("hidden");
                };
                img.src = evt.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    const form = document.getElementById("producerForm");
    if (form) {
        form.addEventListener("submit", (e) => {
            e.preventDefault();
            alert("El perfil no se guardó. La publicación estará disponible cuando se conecte el backend PHP y la base de datos.");
        });
    }
}

function mostrarProductorPublico(nombre) {
    alert(`Perfil del Productor: ${nombre}\n\nConoce sus raíces, tradiciones locales y gastronomía en la finca. Reserva su experiencia en la sección de Reservas.`);
}


/* ==========================================================================
    CATÁLOGO INTERACTIVO Y BÚSQUEDA AVANZADA
   ========================================================================== */

function setupCatalogAndFilters() {
    const searchInput = document.getElementById("searchPlan");
    const locationFilter = document.getElementById("filterLocation");
    const categoryFilter = document.getElementById("filterCategory");
    const priceFilter = document.getElementById("filterPrice");

    function applyFilters() {
        const query = searchInput.value.toLowerCase();
        const loc = locationFilter.value;
        const cat = categoryFilter.value;
        const maxPrice = Number(priceFilter.value) || Infinity;

        const cards = document.querySelectorAll(".plan-card");

        cards.forEach(card => {
            const name = card.dataset.name.toLowerCase();
            const location = card.dataset.location;
            const category = card.dataset.category;
            const price = Number(card.dataset.price);

            const matchesSearch = name.includes(query);
            const matchesLoc = !loc || location === loc;
            const matchesCat = !cat || category === cat;
            const matchesPrice = price <= maxPrice;

            if (matchesSearch && matchesLoc && matchesCat && matchesPrice) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }
        });
    }

    searchInput?.addEventListener("input", applyFilters);
    locationFilter?.addEventListener("change", applyFilters);
    categoryFilter?.addEventListener("change", applyFilters);
    priceFilter?.addEventListener("change", applyFilters);
}

function setupPlanDetails() {
    const plansContainer = document.getElementById("plansContainer");
    const modal = document.getElementById("planModal");
    const closeButton = document.getElementById("closePlan");
    const reserveButton = document.getElementById("reservePlan");
    let selectedCard = null;
    let lastTrigger = null;

    function closePlanDetails() {
        modal.classList.remove("active");
        modal.setAttribute("aria-hidden", "true");
        lastTrigger?.focus();
    }

    plansContainer?.addEventListener("click", (event) => {
        if (!(event.target instanceof Element)) return;
        const trigger = event.target.closest(".btn-plan");
        const card = trigger?.closest(".plan-card");
        if (!trigger || !card) return;

        selectedCard = card;
        lastTrigger = trigger;
        document.getElementById("selectedPlanImage").src = card.querySelector(".plan-image img").src;
        document.getElementById("selectedPlanImage").alt = card.querySelector(".plan-image img").alt;
        document.getElementById("selectedPlan").textContent = card.querySelector(".plan-content h3").textContent;
        document.getElementById("selectedPlanCategory").textContent = card.querySelector(".plan-label").textContent;
        document.getElementById("selectedPlanDescription").textContent = card.querySelector(".plan-content > p").textContent;
        document.getElementById("selectedPlanLocation").textContent = card.querySelector(".plan-info span:first-child").textContent;
        document.getElementById("selectedPlanDuration").textContent = card.querySelector(".plan-info span:last-child").textContent;
        document.getElementById("selectedPlanPrice").textContent = card.querySelector(".plan-footer strong").textContent;

        modal.classList.add("active");
        modal.setAttribute("aria-hidden", "false");
        closeButton.focus();
    });

    closeButton.addEventListener("click", closePlanDetails);
    modal.addEventListener("click", (event) => {
        if (event.target === modal) closePlanDetails();
    });
    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && modal.classList.contains("active")) closePlanDetails();
    });
    reserveButton.addEventListener("click", () => {
        if (!selectedCard) return;
        seleccionarPlan(selectedCard.dataset.name, Number(selectedCard.dataset.price));
        closePlanDetails();
    });
}

function seleccionarPlan(nombrePlan, precio) {
    const sel = document.getElementById("reservationPlan");
    if (sel) {
        sel.value = nombrePlan;
    }
    document.getElementById("reservas")?.scrollIntoView({ behavior: "smooth" });
}


/* ==========================================================================
    CONTROL DE RESERVAS EN TIEMPO REAL Y RETENCIÓN (15 MIN)
   ========================================================================== */

function setupInteractiveCalendar() {
    const calContainer = document.getElementById("calendarDays");
    if (!calContainer) return;

    const monthSelector = document.getElementById("mesCalendario");
    const monthTitle = document.getElementById("calendarMonthTitle");
    const capacitySpan = document.getElementById("availableCapacity");
    const peopleInput = document.getElementById("reservationPeople");
    const today = new Date();
    const year = today.getFullYear();
    const capacities = new Map();
    const fullDays = [5, 12, 19]; // Días simulados agotados
    let selectedStartDate = null;
    let selectedEndDate = null;

    if (monthSelector) monthSelector.value = String(today.getMonth());

    const renderCalendar = () => {
        const month = monthSelector ? Number(monthSelector.value) : today.getMonth();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const firstDayOffset = (new Date(year, month, 1).getDay() + 6) % 7;

        calContainer.innerHTML = "";
        if (monthTitle) {
            monthTitle.textContent = new Intl.DateTimeFormat("es", {
                month: "long",
                year: "numeric"
            }).format(new Date(year, month, 1));
        }

        for (let blank = 0; blank < firstDayOffset; blank++) {
            const placeholder = document.createElement("div");
            placeholder.classList.add("calendar-day-placeholder");
            placeholder.setAttribute("aria-hidden", "true");
            calContainer.appendChild(placeholder);
        }

        for (let day = 1; day <= daysInMonth; day++) {
            const date = `${year}-${String(month + 1).padStart(2, "0")}-${String(day).padStart(2, "0")}`;
            const dayDiv = document.createElement("button");
            dayDiv.type = "button";
            dayDiv.classList.add("calendar-day");
            dayDiv.textContent = day;
            dayDiv.dataset.date = date;
            if (date === selectedStartDate || date === selectedEndDate) {
                dayDiv.classList.add("selected");
            }

            if (fullDays.includes(day)) {
                dayDiv.classList.add("full");
                dayDiv.disabled = true;
                dayDiv.title = "Agotado";
            } else {
                if (!capacities.has(date)) {
                    capacities.set(date, Math.floor(Math.random() * 8) + 2);
                }
                const dailyCapacity = capacities.get(date);
                dayDiv.classList.add("available");
                dayDiv.dataset.capacity = String(dailyCapacity);
                dayDiv.addEventListener("click", () => {
                    if (!selectedStartDate || selectedEndDate || date < selectedStartDate) {
                        selectedStartDate = date;
                        selectedEndDate = null;
                    } else {
                        selectedEndDate = date;
                    }

                    calContainer.querySelectorAll(".calendar-day").forEach(dayButton => {
                        dayButton.classList.toggle(
                            "selected",
                            dayButton.dataset.date === selectedStartDate || dayButton.dataset.date === selectedEndDate
                        );
                    });

                    document.getElementById("selectedReservationDates").textContent = selectedEndDate
                        ? `Inicio: ${selectedStartDate} · Finalización: ${selectedEndDate}`
                        : `Inicio: ${selectedStartDate}. Ahora selecciona la fecha de finalización.`;

                    const startCapacity = capacities.get(selectedStartDate);
                    capacitySpan.textContent = `${startCapacity} cupos disponibles para el día de inicio`;
                    peopleInput.max = String(startCapacity);
                    peopleInput.setCustomValidity(
                        Number(peopleInput.value) > startCapacity
                            ? `El máximo para esta fecha es ${startCapacity} personas.`
                            : ""
                    );
                });
            }

            calContainer.appendChild(dayDiv);
        }

        if (capacitySpan) capacitySpan.textContent = "Por favor selecciona una fecha";
        if (peopleInput) {
            peopleInput.max = "10";
            peopleInput.setCustomValidity("");
        }
    };

    renderCalendar();
    monthSelector?.addEventListener("change", renderCalendar);

    peopleInput?.addEventListener("input", () => {
        const dailyCapacity = selectedStartDate ? capacities.get(selectedStartDate) : null;
        const people = Number(peopleInput.value);

        peopleInput.setCustomValidity(
            dailyCapacity !== undefined && dailyCapacity !== null && people > dailyCapacity
                ? `El máximo para esta fecha es ${dailyCapacity} personas.`
                : ""
        );
    });

    // Selección de horario
    const scheduleBtns = document.querySelectorAll(".schedule-btn");
    scheduleBtns.forEach(btn => {
        btn.addEventListener("click", () => {
            scheduleBtns.forEach(b => b.classList.remove("selected"));
            btn.classList.add("selected");
        });
    });

    // Botón Continuar Reserva
    document.getElementById("continueReservation")?.addEventListener("click", () => {
        const plan = document.getElementById("reservationPlan").value;
        const selectedTimeElem = document.querySelector(".schedule-btn.selected");
        const people = Number(peopleInput.value);

        if (!plan) return alert("Por favor selecciona una experiencia.");
        if (!selectedStartDate) return alert("Por favor selecciona la fecha de inicio.");
        if (!selectedEndDate) return alert("Por favor selecciona la fecha de finalización.");
        if (!selectedTimeElem) return alert("Por favor selecciona un horario.");
        const dailyCapacity = capacities.get(selectedStartDate);
        if (!Number.isInteger(people) || people < 1 || people > dailyCapacity) {
            peopleInput.setCustomValidity(`Ingresa entre 1 y ${dailyCapacity} personas para esta fecha.`);
            peopleInput.reportValidity();
            return;
        }

        const priceMap = {
            "Aventura Natural": 80000,
            "Experiencia Campesina": 95000,
            "Fin de Semana Verde": 180000
        };

        const total = priceMap[plan] * people;

        currentReservation = {
            ref: "VH-" + Math.floor(100000 + Math.random() * 900000),
            plan,
            date: selectedStartDate,
            endDate: selectedEndDate,
            time: selectedTimeElem.dataset.time,
            people,
            total,
            paid: false
        };

        // Iniciar temporizador de retención de 15 minutos (HU-004)
        startReservationTimer(15 * 60);

        // Desplazar al checkout de pago (HU-005)
        prepararCheckout();
    });
}

function startReservationTimer(durationSeconds) {
    const timerBox = document.getElementById("reservationTimer");
    const timerValue = document.getElementById("timerValue");

    timerBox.classList.remove("hidden");
    let remaining = durationSeconds;

    if (reservationTimerInterval) clearInterval(reservationTimerInterval);

    reservationTimerInterval = setInterval(() => {
        const min = Math.floor(remaining / 60);
        const sec = remaining % 60;
        timerValue.textContent = `${String(min).padStart(2, '0')}:${String(sec).padStart(2, '0')}`;

        if (--remaining < 0) {
            clearInterval(reservationTimerInterval);
            alert("El tiempo de retención del cupo ha expirado. Realiza nuevamente tu selección.");
            currentReservation = null;
            timerBox.classList.add("hidden");
            document.getElementById("checkoutContent").classList.add("hidden");
            document.getElementById("checkoutEmpty").classList.remove("hidden");
        }
    }, 1000);
}


/* ==========================================================================
   MÓDULO DE PROCESAMIENTO SEGURO DE PAGOS Y COMPROBANTE PDF
   ========================================================================== */

function setupCheckoutAndPayments() {
    // Selección de pasarela
    const methods = document.querySelectorAll(".payment-method");
    methods.forEach(m => {
        m.addEventListener("click", () => {
            methods.forEach(x => x.classList.remove("selected"));
            m.classList.add("selected");
        });
    });

    // Pagar
    document.getElementById("payButton")?.addEventListener("click", () => {
        if (!currentReservation) return alert("No hay una reserva activa.");

        const selectedMethod = document.querySelector(".payment-method.selected");
        const emailInput = document.getElementById("paymentEmail").value;

        if (!selectedMethod) return alert("Selecciona un método de pago (PSE, Tarjeta o Billetera).");
        if (!emailInput) return alert("Ingresa un correo para enviar el comprobante.");

        // Detener temporizador
        if (reservationTimerInterval) clearInterval(reservationTimerInterval);
        document.getElementById("reservationTimer").classList.add("hidden");

        // Completar reserva
        currentReservation.paid = true;
        currentReservation.method = selectedMethod.dataset.method;
        currentReservation.userEmail = emailInput;

        // Generar comprobante digital (HU-005)
        mostrarComprobante(currentReservation);
    });
}

function prepararCheckout() {
    document.getElementById("checkoutEmpty").classList.add("hidden");
    document.getElementById("checkoutContent").classList.remove("hidden");
    document.getElementById("receiptPrint").classList.add("hidden");

    document.getElementById("checkoutPlan").textContent = currentReservation.plan;
    document.getElementById("checkoutDate").textContent = currentReservation.date;
    document.getElementById("checkoutEndDate").textContent = currentReservation.endDate;
    document.getElementById("checkoutTime").textContent = currentReservation.time;
    document.getElementById("checkoutPeople").textContent = currentReservation.people;
    document.getElementById("checkoutTotal").textContent = "$" + currentReservation.total.toLocaleString();

    document.getElementById("pagos")?.scrollIntoView({ behavior: "smooth" });
}

function mostrarComprobante(booking) {
    document.getElementById("checkoutContent").classList.add("hidden");
    const receipt = document.getElementById("receiptPrint");
    receipt.classList.remove("hidden");

    document.getElementById("receiptReference").textContent = booking.ref;
    document.getElementById("receiptPlan").textContent = booking.plan;
    document.getElementById("receiptDate").textContent = booking.date;
    document.getElementById("receiptEndDate").textContent = booking.endDate;
    document.getElementById("receiptTime").textContent = booking.time;
    document.getElementById("receiptPeople").textContent = booking.people;
    document.getElementById("receiptMethod").textContent = booking.method;
    document.getElementById("receiptTotal").textContent = "$" + booking.total.toLocaleString();
    document.getElementById("receiptUser").textContent = booking.userEmail;

    alert("¡Pago procesado con éxito! Se ha generado tu comprobante digital con referencia única.");
}


/* ==========================================================================
   NAVEGACIÓN GENERAL Y MENÚ RESPONSIVE
   ========================================================================== */

function setupNavigation() {
    const menuBtn = document.getElementById("menuBtn");
    const navMenu = document.getElementById("navMenu");

    if (menuBtn && navMenu) {
        menuBtn.addEventListener("click", () => {
            navMenu.classList.toggle("active");
        });
    }

    document.querySelectorAll(".nav-menu a").forEach(link => {
        link.addEventListener("click", () => {
            navMenu?.classList.remove("active");
        });
    });
}