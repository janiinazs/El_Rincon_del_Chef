<template>
  <div class="hero-section">
    <h1 class="hero-title">Tu espacio para compartir y descubrir recetas deliciosas</h1>
    <p class="hero-subtitle">Desde lo tradicional hasta lo creativo. ¡Cocina con pasión y sabor!</p>
    <router-link to="/recetas" class="cta-button">🍽️ Explorar recetas</router-link>
  </div>

  <section class="destacadas">
    <h2 class="destacadas-title">⭐ Recetas destacadas</h2>
    <div class="recetas-grid">
      <!-- Tarjeta 1 -->
      <div class="tarjeta">
        <img src="https://th.bing.com/th/id/R.1f7f520f19b88d9d7129087bb5fb17bc?rik=5TjIvYcNNEy%2bjA&pid=ImgRaw&r=0&sres=1&sresct=1" alt="Torta de chocolate casera" />
        <h3 class="titulo-receta">Torta de chocolate casera</h3>
        <p class="autor">por Chef Ana</p>
        <div class="tags">
          <span class="tag">rápida</span>
        </div>
      </div>

      <!-- Tarjeta 2 -->
      <div class="tarjeta">
        <img src="https://th.bing.com/th/id/R.6ffbbe11ad0fb687d921bc3ba665804d?rik=GHa9Xvw7MJidXg&riu=http%3a%2f%2fmilrecetas.net%2fwp-content%2fuploads%2f2017%2f08%2fpasta-al-pesto-3.jpg&ehk=mhZ6%2b13g1jP%2fOoq79H3S0aWMgmFENr%2ffL7kHTJ0HQ0Y%3d&risl=&pid=ImgRaw&r=0" alt="Pasta al pesto" />
        <h3 class="titulo-receta">Pasta al pesto</h3>
        <p class="autor">por Chef Marco</p>
        <div class="tags">
          <span class="tag">vegana</span>
          <span class="tag">rápida</span>
        </div>
      </div>

      <!-- Tarjeta 3 -->
      <div class="tarjeta">
        <img src="https://th.bing.com/th/id/R.8fe488121610e8df5b01288cbb18194c?rik=cWWGpXJnmBqCJQ&pid=ImgRaw&r=0" alt="Ensalada tropical" />
        <h3 class="titulo-receta">Ensalada tropical</h3>
        <p class="autor">por Chef Luisa</p>
        <div class="tags">
          <span class="tag">vegana</span>
          <span class="tag">sin gluten</span>
        </div>
      </div>

      <!-- Tarjeta 4 -->
      <div class="tarjeta">
        <img src="https://lasrecetasdemiabuela.recipesown.com/wp-content/uploads/2024/04/Pollo-a-la-Naranja-3.webp" alt="Pollo a la naranja" />
        <h3 class="titulo-receta">Pollo a la naranja</h3>
        <p class="autor">por Chef Miguel</p>
        <div class="tags">
          <span class="tag">fuerte</span>
        </div>
      </div>
    </div>
  </section>
  <footer class="footer">
  © 2025 El Rincón del Chef | Hecho con <span class="corazon">❤️</span> en Manta, Ecuador
</footer>
</template>

<style scoped>
/* Sección de bienvenida */
.hero-section {
  background-color: #ffe8cc;
  text-align: center;
  padding: 40px 20px;
  border-bottom: 1px solid #eee;
}

.hero-title {
  font-size: 2rem;
  color: #c14400;
  font-weight: bold;
  margin-bottom: 10px;
}

.hero-subtitle {
  font-size: 1rem;
  color: #444;
  margin-bottom: 20px;
}

.cta-button {
  background-color: #ff7300;
  color: white;
  padding: 10px 20px;
  text-decoration: none;
  border-radius: 6px;
  font-weight: 600;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  transition: background 0.2s ease;
}

.cta-button:hover {
  background-color: #e25f00;
}

/* Sección destacadas */
.destacadas {
  padding: 40px 20px;
  text-align: center;
}

.destacadas-title {
  font-size: 1.5rem;
  color: #e55a00;
  margin-bottom: 24px;
}

.recetas-grid {
  display: flex;
  justify-content: center;
  gap: 24px;
  flex-wrap: wrap;
}

/* Tarjeta individual */
.tarjeta {
  background-color: #fff7f0;
  padding: 16px;
  border-radius: 12px;
  width: 260px;
  box-shadow: 0 3px 8px rgba(0,0,0,0.05);
  text-align: left;
  transition: transform 0.2s;
}

.tarjeta:hover {
  transform: translateY(-5px);
}

.tarjeta img {
  width: 100%;
  height: 160px;
  object-fit: cover;
  border-radius: 8px;
  margin-bottom: 12px;
}

.titulo-receta {
  font-size: 1.1rem;
  color: #e55a00;
  margin: 0 0 4px;
}

.autor {
  font-size: 0.9rem;
  color: #555;
  margin: 0;
}

/* Etiquetas */
.tags {
  margin-top: 10px;
  display: flex;
  gap: 6px;
  flex-wrap: wrap;
}
/* footer elegante */
.tag {
  background-color: #ffe8d6;
  color: #c14400;
  font-size: 0.75rem;
  padding: 4px 8px;
  border-radius: 12px;
  font-weight: 500;
}
.footer {
  margin-top: 60px;
  padding: 20px;
  text-align: center;
  font-size: 0.9rem;
  color: #444;
  background-color: #fffdf9;
  border-top: 1px solid #f0f0f0;
}
.corazon {
  color: #e63946;
  font-size: 1rem;
  margin: 0 4px;
}
</style>
