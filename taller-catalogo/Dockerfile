FROM node:22-alpine
WORKDIR /app
COPY package.json ./
RUN npm install --omit=dev --no-audit --no-fund
COPY server.mjs model.mjs index.html ./
USER node
EXPOSE 3000
CMD ["node","server.mjs"]
