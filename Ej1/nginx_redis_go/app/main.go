package main

import (
	"context"
	"fmt"
	"net/http"

	"github.com/redis/go-redis/v9"
)

var ctx = context.Background()

func handler(w http.ResponseWriter, r *http.Request) {

	rdb := redis.NewClient(&redis.Options{
		Addr: "redis:6379",
	})

	err := rdb.Set(ctx, "mensaje", "Conexión a Redis exitosa", 0).Err()
	if err != nil {
		fmt.Fprintf(w, "Error al conectar con Redis: %v", err)
		return
	}

	val, err := rdb.Get(ctx, "mensaje").Result()
	if err != nil {
		fmt.Fprintf(w, "Error al obtener valor: %v", err)
		return
	}

	fmt.Fprintf(w, val)
}

func main() {
	http.HandleFunc("/", handler)
	http.ListenAndServe(":8080", nil)
}