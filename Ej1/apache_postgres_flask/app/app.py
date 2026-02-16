from flask import Flask
import psycopg2
from psycopg2 import OperationalError

app = Flask(__name__)

# Configuración de la base de datos
DB_HOST = "postgres"
DB_NAME = "testdb"
DB_USER = "user"
DB_PASS = "password"


def test_connection():
    try:
        conn = psycopg2.connect(
            host=DB_HOST,
            database=DB_NAME,
            user=DB_USER,
            password=DB_PASS
        )
        conn.close()
        return True
    except OperationalError:
        return False


@app.route("/")
def index():
    if test_connection():
        return "¡Conexión a PostgreSQL exitosa!"
    else:
        return "Error al conectar con PostgreSQL"


if __name__ == "__main__":
    app.run(host="0.0.0.0", port=5000)
