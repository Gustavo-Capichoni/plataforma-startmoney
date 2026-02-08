    function parseBrazilianNumber(str) {
      return parseFloat(str.replace(/\./g, '').replace(',', '.'));
    }

    function formatBrazilianNumber(num) {
      return num.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    // Gerador simples UID no padrão XxxYY (ex: 7xx91)
    function gerarUID(index) {
      const letras = ['x','y','z'];
      const letra = letras[index % letras.length];
      const num1 = (Math.floor(index / 10) % 10);
      const num2 = index % 10;
      return `${num1}${letra}${letra}${num2}${num1}`;
    }

    // Gerador de nome simples combinando arrays
    const nomes = [
  "João", "Maria", "Carlos", "Ana", "Fernanda", "Rafael", "Patrícia", "Bruno", "Larissa", "Lucas",
  "Juliana", "Tiago", "Camila", "Igor", "Renata", "Marcos", "Sofia", "Pedro", "Aline", "Felipe",
  "Gabriel", "Isabela", "Marcelo", "Beatriz", "Diego", "Amanda", "Eduardo", "Carla", "Vitor", "Bianca",
  "André", "Catarina", "Fernando", "Larissa", "Thiago", "Elisa", "Rodrigo", "Natália", "Vinícius", "Priscila",
  "Fábio", "Júlia", "Leandro", "Paula", "Caio", "Mônica", "Alexandre", "Simone", "Renan", "Bruna"
];

    const sobrenomes = [
  "Silva", "Oliveira", "Souza", "Paula", "Lima", "Costa", "Gomes", "Martins", "Rocha", "Mendes",
  "Almeida", "Nascimento", "Lopes", "Ferreira", "Carvalho", "Pereira", "Barbosa", "Santana", "Moraes", "Dias",
  "Ribeiro", "Correia", "Santos", "Moura", "Barros", "Freitas", "Campos", "Teixeira", "Cavalcanti", "Cardoso",
  "Farias", "Silveira", "Tavares", "Viana", "Macedo", "Castro", "Rezende", "Duarte", "Neves", "Cunha"
];

    function gerarNome() {
      const nome = nomes[Math.floor(Math.random() * nomes.length)];
      const sobrenome = sobrenomes[Math.floor(Math.random() * sobrenomes.length)];
      return `${nome} ${sobrenome}`;
    }

    // Gerador de valor entre 500,00 e 10.000,00
    function gerarValor() {
      const valorNum = (Math.random() * 9500) + 500;
      return formatBrazilianNumber(valorNum);
    }

    // Montar a lista nomesBase com 200 entradas
    const nomesBase = [];
    for(let i=0; i<200; i++){
      nomesBase.push([gerarUID(i), gerarNome(), gerarValor()]);
    }

    const listaContainer = document.getElementById("nameListkl");

    function criarItemLista([codigo, nome, valor]) {
      const li = document.createElement("li");

      const spanCodigo = document.createElement("span");
      spanCodigo.className = "codekl";
      spanCodigo.textContent = codigo;

      const spanNome = document.createTextNode(nome);

      const spanPercent = document.createElement("span");
      spanPercent.className = "percentkl";

      const spanValor = document.createElement("span");
      spanValor.className = "amountkl";
      spanValor.textContent = "USDT:" + valor;

      li.appendChild(spanCodigo);
      li.appendChild(spanNome);
      li.appendChild(spanPercent);
      li.appendChild(spanValor);

      const valorFloat = parseBrazilianNumber(valor);
      spanPercent.textContent = "USDT:" + formatBrazilianNumber(valorFloat * 0.35);

      return li;
    }

    // Preencher lista inicial com 150 nomes (primeiros 150 de nomesBase)
    for(let i=0; i<150; i++){
      listaContainer.appendChild(criarItemLista(nomesBase[i]));
    }

    function atualizarTopo() {
      const novo = nomesBase[Math.floor(Math.random() * nomesBase.length)];
      const novoLi = criarItemLista(novo);
      novoLi.classList.add("updatedkl");
      listaContainer.insertBefore(novoLi, listaContainer.firstChild);
      const removido = listaContainer.lastChild;
      listaContainer.removeChild(removido);
    }

    setInterval(atualizarTopo, 1000);