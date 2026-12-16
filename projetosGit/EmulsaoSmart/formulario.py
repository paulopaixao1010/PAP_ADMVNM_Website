from flask import Flask, request, render_template_string, jsonify

app = Flask(__name__)

# Inicialização dos valores dos sensores
valores_sensores = {
    'ph': 7.0,
    'concentracao': 5.0,
    'nivel': 15.0  # valor inicial do nível (em cm, %, etc.)
}

# HTML do formulário
formulario_html = """
<form method="post">
  pH: <input type="number" step="0.01" name="ph" value="{{ ph }}"><br>
  Concentração de óleo (%): <input type="number" step="0.01" name="concentracao" value="{{ concentracao }}"><br>
  Nível (% ou cm): <input type="number" step="0.01" name="nivel" value="{{ nivel }}"><br>
  <input type="submit" value="Atualizar">
</form>

<p>Valores atuais:</p>
<ul>
  <li>pH: {{ valores['ph'] }}</li>
  <li>Concentração de óleo: {{ valores['concentracao'] }}%</li>
  <li>Nível: {{ valores['nivel'] }}%</li>
</ul>
"""

@app.route('/', methods=['GET', 'POST'])
def index():
    if request.method == 'POST':
        # Atualiza os valores dos sensores com os dados do formulário
        for key in valores_sensores:
            if key in request.form:
                try:
                    valores_sensores[key] = float(request.form[key])
                except ValueError:
                    pass  # Se houver um erro de conversão, ignoramos (opcional)

    # Passa os valores dos sensores para o template
    return render_template_string(formulario_html, valores=valores_sensores, **valores_sensores)

@app.route('/dados')
def dados():
    # Retorna os valores dos sensores em formato JSON
    return jsonify(valores_sensores)

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000)
