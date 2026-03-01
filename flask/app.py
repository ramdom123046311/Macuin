from flask import Flask, render_template

app = Flask(__name__)

@app.route('/login')
def login():
    return render_template('login.html')

@app.route('/catalogo')
def catalogo():
    return render_template('catalogo.html')

@app.route('/producto/<int:id>')
def producto(id):
    return render_template('productos.html', producto_id=id)

@app.route('/carrito')
def carrito():
    return render_template('carrito.html')

@app.route('/pedidos')
def pedidos():
    return render_template('pedidos.html')

@app.route('/registro_usuario')
def registro_usuario():
    return render_template('registro_usuario.html')

if __name__ == '__main__':
    app.run(debug=True)