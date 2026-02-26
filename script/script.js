document.addEventListener("DOMContentLoaded", () => {
 const ta = document.querySelector("textarea[name='komentar']");
 if (!ta) return;
 ta.addEventListener("keydown", (e) => {
   if (e.key === "Enter" && (e.ctrlKey || e.metaKey)) ta.form.submit();
 });
});