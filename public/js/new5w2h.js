let count = 1; // Começa de 2 porque já existe o "_1" nos IDs/names

document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("btnNew").addEventListener("click", function (e) {
        e.preventDefault();
        count++; // Incrementa o contador para os próximos IDs

        const table = document.createElement("table");
        table.className = "table table-sm";

        // Define o ID dinamicamente se quiser usar depois (opcional)
        table.id = `table${count}`;

        table.innerHTML = `
            <thead>
                <th></th>
                <th colspan="2" style="height: auto;"></th>
            </thead>
            <tbody id="tbody${count}">
                <tr>
                    <td colspan="3">
                        <input type="text" name="what_${count}" id="what_${count}" class="form form-control" placeholder="WHAT? (O quê?)" required>
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="text" name="why_${count}" id="why_${count}" class="form form-control" placeholder="WHY? (Por quê?)" required>
                    </td>
                    <td colspan="2">
                        <input type="text" name="where_${count}" id="where_${count}" class="form form-control" placeholder="WHERE? (Onde?)" required>
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="text" name="when_${count}" id="when_${count}" class="form form-control" placeholder="WHEN? (Quando?)" required>
                    </td>
                    <td colspan="2">
                        <input type="text" name="who_${count}" id="who_${count}" class="form form-control" placeholder="WHO? (Quem?)" required>
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="text" name="how_${count}" id="how_${count}" class="form form-control" placeholder="HOW? (Como?)" required>
                    </td>
                    <td>
                        <input type="text" name="how_much_${count}" id="how_much_${count}" class="form form-control" placeholder="HOW MUCH? (Quanto Custa?)" required>
                    </td>
                    <td><a class="btn btn-danger btnRemove"><b><i class="bi bi-x"></i></b></a></td>
                </tr>
            </tbody>
        `;

        // Adiciona a nova tabela ao formulário
        document.getElementById("form5w2h").appendChild(table);
        document.getElementById('size').value = count;

        // Permite remover a tabela individualmente
        table.querySelector(".btnRemove").addEventListener("click", function () {
            table.remove();
            count--;
            document.getElementById('size').value = count;
        });
    });
});
