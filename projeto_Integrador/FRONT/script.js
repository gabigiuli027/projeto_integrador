// Endereço do back-end (ajuste se a sua pasta for diferente)
const API = "http://localhost/projeto_integrador/BACK/index.php";

// pk = nome do id | manual = o id é informado (id_pessoa) | semEditar = não tem update
const E = {
    pessoa: { nome: "Pessoas", pk: "id_pessoa", campos: [["nome", "Nome"], ["email", "E-mail", "email"], ["telefone", "Telefone"], ["cpf", "CPF"], ["data_nascimento", "Data de nascimento", "date"], ["tipo_pessoa", "Tipo de pessoa"]] },
    aluno: { nome: "Alunos", pk: "id_pessoa", manual: true, campos: [["matricula", "Matrícula"], ["id_turma", "ID da turma", "number"]] },
    funcionario: { nome: "Funcionários", pk: "id_pessoa", manual: true, campos: [["nif", "NIF"]] },
    visitante: { nome: "Visitantes", pk: "id_pessoa", manual: true, semEditar: true, campos: [] },
    curso: { nome: "Cursos", pk: "id_curso", campos: [["nome", "Nome"], ["descricao", "Descrição"]] },
    turma: { nome: "Turmas", pk: "id_turma", campos: [["nome", "Nome"], ["horario_inicio", "Horário de início", "time"], ["horario_fim", "Horário de fim", "time"], ["data_inicio", "Data de início", "date"], ["data_fim", "Data de fim", "date"], ["id_curso", "ID do curso", "number"]] },
    acesso: { nome: "Acessos", pk: "id_acesso", campos: [["id_pessoa", "ID da pessoa", "number"], ["data_hora", "Data e hora", "datetime-local"], ["tipo", "Tipo (ex.: entrada)"]] }
};

let atual = "pessoa";
let editando = null;
let dadosAtuais = [];

const $ = id => document.getElementById(id);


// EVITA HTML INJETADO NA TABELA
function esc(valor) {
    return String(valor ?? "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;");
}


// MENSAGENS
function aviso(texto, tipo) {
    const m = $("msg");
    m.textContent = texto;
    m.className = "msg " + tipo;
}

function limpaAviso() {
    $("msg").className = "msg";
}


// CONSULTAR O BACKEND
async function chamar(metodo, id, corpo) {

    const url = API + "?rota=" + atual +
        (id !== null ? "&id=" + encodeURIComponent(id) : "");

    const op = { method: metodo };

    if (corpo) {
        op.headers = { "Content-Type": "application/json" };
        op.body = JSON.stringify(corpo);
    }

    const r = await fetch(url, op);
    const txt = await r.text();

    let json;
    try {
        json = JSON.parse(txt);
    } catch (e) {
        throw new Error("O servidor não devolveu JSON. Confira o caminho da API e o config.php.");
    }

    if (!r.ok || (json && json.erro)) {
        throw new Error((json && json.erro) || "Erro " + r.status);
    }

    return json;
}


// MENU
function montaMenu() {
    Object.keys(E).forEach(k => {
        const b = document.createElement("button");
        b.textContent = E[k].nome;
        b.dataset.k = k;
        b.onclick = () => trocar(k);
        $("menu").appendChild(b);
    });
}

function trocar(k) {
    atual = k;
    editando = null;
    limpaAviso();

    document.querySelectorAll("nav button").forEach(b =>
        b.classList.toggle("on", b.dataset.k === k)
    );

    $("titulo").textContent = E[k].nome;
    $("sub").textContent = "Cadastre, edite e exclua registros.";

    montaForm();
    carregar();
}


// FORMULÁRIO
function montaForm() {

    const e = E[atual];
    const f = $("form");
    f.innerHTML = "";

    const lista = [];
    if (e.manual) lista.push([e.pk, "ID da pessoa", "number"]);
    e.campos.forEach(c => lista.push(c));

    lista.forEach(([n, l, t]) => {

        const lb = document.createElement("label");
        lb.textContent = l;

        const i = document.createElement("input");
        i.name = n;
        i.type = t || "text";
        i.required = true;

        if (t === "time") i.step = 1;
        if (n === e.pk && editando !== null) i.disabled = true;

        lb.appendChild(i);
        f.appendChild(lb);
    });

    const a = document.createElement("div");
    a.className = "acoes";
    a.innerHTML =
        '<button class="btn" type="submit">' +
        (editando !== null ? "Salvar alterações" : "Cadastrar") +
        '</button>' +
        (editando !== null
            ? '<button class="btn sec" type="button" id="cancelar">Cancelar</button>'
            : "");

    f.appendChild(a);

    if (editando !== null) {
        $("cancelar").onclick = () => {
            editando = null;
            montaForm();
            limpaAviso();
        };
    }
}

// Preenche o formulário com os dados do registro que será editado
function preencheForm(registro) {
    [...$("form").elements].forEach(campo => {

        if (!campo.name || !(campo.name in registro)) return;

        let valor = registro[campo.name] ?? "";

        if (campo.type === "datetime-local") {
            valor = String(valor).slice(0, 16).replace(" ", "T");
        }

        campo.value = valor;
    });
}


// SALVAR (CADASTRAR OU EDITAR)
$("form").addEventListener("submit", async ev => {

    ev.preventDefault();

    const e = E[atual];
    const corpo = {};

    [...$("form").elements].forEach(x => {
        if (x.name && !x.disabled) corpo[x.name] = x.value;
    });

    if (corpo.data_hora) {
        corpo.data_hora = corpo.data_hora.replace("T", " ") +
            (corpo.data_hora.length === 16 ? ":00" : "");
    }

    try {
        let r;

        if (editando !== null) {
            delete corpo[e.pk];
            r = await chamar("PUT", editando, corpo);
        } else {
            r = await chamar("POST", null, corpo);
        }

        aviso(r.mensagem || "Salvo com sucesso!", "ok");

        editando = null;
        montaForm();
        carregar();

    } catch (err) {
        aviso(err.message, "erro");
    }
});


// LISTAR
async function carregar() {

    const e = E[atual];
    const box = $("lista");

    box.innerHTML = '<div class="vazio">Carregando...</div>';

    try {
        const dados = await chamar("GET", null, null);
        dadosAtuais = dados;

        if (!Array.isArray(dados) || dados.length === 0) {
            box.innerHTML = '<div class="vazio">Nenhum registro ainda. Use o formulário acima para cadastrar.</div>';
            return;
        }

        const cols = Object.keys(dados[0]);

        let h = "<table><thead><tr>" +
            cols.map(c => "<th>" + esc(c.replace(/_/g, " ")) + "</th>").join("") +
            "<th></th></tr></thead><tbody>";

        dados.forEach((d, i) => {
            h += "<tr>" + cols.map(c => "<td>" + esc(d[c]) + "</td>").join("") +
                '<td class="fim">' +
                (e.semEditar ? "" : '<button class="btn sm sec" data-acao="editar" data-i="' + i + '">Editar</button>') +
                '<button class="btn sm del" data-acao="excluir" data-i="' + i + '">Excluir</button>' +
                "</td></tr>";
        });

        h += "</tbody></table>";
        box.innerHTML = h;

    } catch (err) {
        box.innerHTML = '<div class="vazio">Não foi possível carregar os registros.</div>';
        aviso(err.message, "erro");
    }
}


// BOTÕES EDITAR / EXCLUIR (da tabela)
$("lista").addEventListener("click", async ev => {

    const b = ev.target.closest("button[data-acao]");
    if (!b) return;

    const e = E[atual];
    const registro = dadosAtuais[Number(b.dataset.i)];
    const id = registro[e.pk];

    if (b.dataset.acao === "editar") {
        editando = id;
        limpaAviso();
        montaForm();
        preencheForm(registro);
        window.scrollTo({ top: 0, behavior: "smooth" });
        return;
    }

    if (b.dataset.acao === "excluir") {

        if (!confirm("Deseja realmente excluir este registro?")) return;

        try {
            const r = await chamar("DELETE", id, null);
            aviso(r.mensagem || "Registro excluído!", "ok");

            if (editando === id) {
                editando = null;
                montaForm();
            }

            carregar();

        } catch (err) {
            aviso(err.message, "erro");
        }
    }
});


// INICIAR SISTEMA
montaMenu();
trocar("pessoa");