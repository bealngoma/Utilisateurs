// Inscription
fetch("api/register.php", {
  method: "POST",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify({ nom: "Jean", email: "jean@test.com", mot_de_passe: "123456" })
})
.then(res => res.json())
.then(data => console.log(data));

// Connexion
fetch("api/login.php", {
  method: "POST",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify({ email: "jean@test.com", mot_de_passe: "123456" })
})
.then(res => res.json())
.then(data => console.log(data));