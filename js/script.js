// Este é o seu primeiro script para o site de receitas
const nomeUsuario = "Otávio";
const metaCalorias = 800;

console.log("Sistema de Receitas do " + nomeUsuario + " inicializado!");

// Simulação de lógica para o seu plano de saúde:
if (metaCalorias < 600) {
  console.log("Dica de QA: Filtro de receitas leves ativado.");
} else {
  console.log(
    "A quantidade é maior que o ideal saudável "(metaCalorias),
    "... melhora isso ai",
  );
}
