FROM node:20-alpine

WORKDIR /app

# Copiar package.json e instalar dependencias
COPY app/package.json .
RUN npm install

# Copiar el resto de la aplicación
COPY app/ .

# Exponer el puerto que usa Express
EXPOSE 3000

# Ejecutar la app
CMD ["node", "index.js"]
