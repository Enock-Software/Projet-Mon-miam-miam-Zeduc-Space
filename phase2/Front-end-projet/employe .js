const employees = [
  {
    id: "E1",
    name: "Loïc SANGO",
    email: "loic@sango.cm",
    role: "Caissier",
    activity: "Aujourd'hui\nà 14h20"
  },
  {
    id: "E2",
    name: "Farida SENKE",
    email: "farida@senke.cm",
    role: "Cuisine",
    activity: "Aujourd'hui\nà 11h45"
  },
  {
    id: "E3",
    name: "Alex MOUREAU",
    email: "alex.moureau@miam.cm",
    role: "Cuisine",
    manager: true,
    activity: "Hier à\n22h10"
  },
  {
    id: "E4",
    name: "Chantal EBELLE",
    email: "chantal@miam.cm",
    role: "Caissier",
    activity: "Aujourd'hui\nà 08h30"
  }
];

const list = document.getElementById("employeeList");
const searchInput = document.getElementById("searchInput");
const roleFilter = document.getElementById("roleFilter");
const toast = document.getElementById("toast");

function renderEmployees() {
  const query = searchInput.value.toLowerCase().trim();
  const role = roleFilter.value;

  const filteredEmployees = employees.filter((employee) => {
    const employeeText =
      `${employee.name} ${employee.email}`.toLowerCase();

    const matchesSearch = employeeText.includes(query);
    const matchesRole = role === "all" || employee.role === role;

    return matchesSearch && matchesRole;
  });

  if (filteredEmployees.length === 0) {
    list.innerHTML = `
      <div class="empty">
        Aucun employé ne correspond à votre recherche.
      </div>
    `;

    return;
  }

  list.innerHTML = filteredEmployees.map((employee) => {
    const roleClass = employee.manager ? "manager" : "";
    const roleText = employee.manager
      ? "CUISINIER EN CHEF"
      : `● ${employee.role.toUpperCase()}`;

    return `
      <div class="employee-row" data-id="${employee.id}">

        <div class="employee">
          <div class="employee-avatar">
            ${employee.id}
          </div>

          <div class="employee-name">
            <strong>${employee.name}</strong>
            <small>${employee.email}</small>
          </div>
        </div>

        <div>
          <span class="role ${roleClass}">
            ${roleText}
          </span>
        </div>

        <div class="activity">
          ${employee.activity.replace("\n", "  
")}
        </div>

        <div class="actions">
          <button data-action="edit">
            Modifier
          </button>

          <button class="reset" data-action="reset">
            Réinitialiser  

            le mot de passe
          </button>

          <button class="disable" data-action="disable">
            Désactiver
          </button>
        </div>

      </div>
    `;
  }).join("");
}

function showToast(message) {
  toast.textContent = message;
  toast.classList.add("show");

  clearTimeout(window.toastTimer);

  window.toastTimer = setTimeout(() => {
    toast.classList.remove("show");
  }, 2800);
}

searchInput.addEventListener("input", renderEmployees);
roleFilter.addEventListener("change", renderEmployees);

document.getElementById("filterButton").addEventListener("click", () => {
  showToast("Filtres avancés disponibles prochainement.");
});

document.getElementById("bellButton").addEventListener("click", () => {
  showToast("Aucune nouvelle notification.");
});

document.getElementById("logoutButton").addEventListener("click", () => {
  showToast("Déconnexion simulée.");
});

document.querySelectorAll(".navigation a").forEach((link) => {
  link.addEventListener("click", (event) => {
    event.preventDefault();

    document.querySelectorAll(".navigation a")
      .forEach((item) => {
        item.classList.remove("active");
      });

    link.classList.add("active");

    showToast(`${link.dataset.page} sélectionné`);
  });
});

list.addEventListener("click", (event) => {
  const button = event.target.closest("[data-action]");

  if (!button) {
    return;
  }

  const row = button.closest(".employee-row");
  const name = row.querySelector(".employee-name strong").textContent;
  const action = button.dataset.action;

  const messages = {
    edit: `Modification de ${name}`,
    reset: `Lien de réinitialisation envoyé à ${name}`,
    disable: `${name} a été désactivé`
  };

  showToast(messages[action]);
});

const modal = document.getElementById("employeeModal");

function openModal() {
  modal.classList.add("open");
  modal.setAttribute("aria-hidden", "false");
  document.getElementById("newName").focus();
}

function closeModal() {
  modal.classList.remove("open");
  modal.setAttribute("aria-hidden", "true");
}

document.getElementById("createButton")
  .addEventListener("click", openModal);

document.getElementById("modalClose")
  .addEventListener("click", closeModal);

modal.addEventListener("click", (event) => {
  if (event.target === modal) {
    closeModal();
  }
});

document.getElementById("employeeForm")
  .addEventListener("submit", (event) => {
    event.preventDefault();

    const name = document.getElementById("newName").value;

    showToast(`${name} a été ajouté à l'équipe`);

    event.target.reset();
    closeModal();
  });

document.getElementById("menuButton")
  .addEventListener("click", () => {
    document.getElementById("sidebar").classList.toggle("open");
  });

renderEmployees();
