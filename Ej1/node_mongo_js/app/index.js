const express = require('express');
const { MongoClient } = require('mongodb');

const app = express();
const port = 3000;

const url = 'mongodb://mongo:27017';
const dbName = 'testdb';

app.get('/', async (req, res) => {
    try {
        const client = new MongoClient(url);
        await client.connect();
        const db = client.db(dbName);
        const collections = await db.collections();
        await client.close();
        res.send(`Conexión a MongoDB exitosa. Colecciones: ${collections.length}`);
    } catch (err) {
        res.send('Error al conectar a MongoDB: ' + err.message);
    }
});

app.listen(port, () => {
    console.log(`Servidor Express escuchando en http://localhost:${port}`);
});
