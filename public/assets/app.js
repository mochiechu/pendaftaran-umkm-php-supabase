// Validasi di browser agar pengguna cepat tahu isian yang salah.
// Validasi utama tetap dilakukan di server (api/register.php).
const form = document.getElementById("form");

if (form) {
  const btn = document.getElementById("btn");
  const btnText = btn.textContent;
  const domainField = document.getElementById("domain-name-field");
  const domainInput = form.elements.domain_name;

  const rules = {
    owner_name:    v => v.trim().length > 0,
    business_name: v => v.trim().length > 0,
    business_type: v => v.trim().length > 0,
    phone:         v => /^\+?[0-9\s\-()]{8,20}$/.test(v.trim()),
    email:         v => v.trim() === "" || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()),
  };

  const setInvalid = (el, bad) => el.closest(".field").classList.toggle("invalid", bad);

  function updateDomainField() {
    const hasDomain = form.querySelector('input[name="has_domain"]:checked')?.value === "Ya";
    domainField.hidden = !hasDomain;
    domainInput.disabled = !hasDomain;
    domainInput.required = hasDomain;
    if (!hasDomain) setInvalid(domainInput, false);
  }

  updateDomainField();

  function validate() {
    let ok = true;
    for (const [name, test] of Object.entries(rules)) {
      const el = form.elements[name];
      const valid = test(el.value);
      setInvalid(el, !valid);
      if (!valid) ok = false;
    }
    const picked = form.querySelector('input[name="has_domain"]:checked');
    form.querySelector('input[name="has_domain"]').closest(".field").classList.toggle("invalid", !picked);
    if (!picked) ok = false;
    if (picked?.value === "Ya") {
      const validDomain = domainInput.value.trim().length > 0 && domainInput.value.trim().length <= 253;
      setInvalid(domainInput, !validDomain);
      if (!validDomain) ok = false;
    }
    return ok;
  }

  form.addEventListener("input", e => {
    const name = e.target.name;
    if (rules[name]) setInvalid(e.target, !rules[name](e.target.value));
    if (name === "domain_name") {
      const validDomain = e.target.value.trim().length > 0 && e.target.value.trim().length <= 253;
      setInvalid(e.target, !validDomain);
    }
    if (name === "has_domain") e.target.closest(".field").classList.remove("invalid");
  });

  form.addEventListener("change", e => {
    if (e.target.name === "has_domain") updateDomainField();
  });

  form.addEventListener("submit", e => {
    if (!validate()) {
      e.preventDefault();
      form.querySelector(".field.invalid input")?.focus();
      return;
    }
    btn.disabled = true;
    btn.textContent = "Mengirim...";
  });

  // tombol dipulihkan jika pengguna kembali ke halaman ini lewat tombol Back
  window.addEventListener("pageshow", () => {
    btn.disabled = false;
    btn.textContent = btnText;
  });
}
