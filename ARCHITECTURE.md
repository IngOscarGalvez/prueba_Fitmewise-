# ARQUITECTURA.md: Monolito Modular de Gimnasio

## 1. Contextos Delimitados (Bounded Contexts)

### AccessControl (Dominio Principal)
- **Responsabilidad**: Gestión de entradas (check-ins), validación de usuarios y registro de acceso físico.
- **Prioridad**: Alta disponibilidad y baja latencia.
- **Propiedad de Datos**: `check_ins`, `gates`, `user_status`.

### Engagement (Dominio de Soporte)
- **Responsabilidad**: Retención de usuarios, contenido motivacional, recompensas.
- **Prioridad**: Consistencia eventual.
- **Propiedad de Datos**: `user_quotes`, `achievements`.

---

## 2. Patrón de Comunicación Inter-modular

Para evitar el **Fallo Crítico** por acoplamiento directo, la comunicación sigue un enfoque **Asíncrono Basado en Eventos**.

- **Productor**: `AccessControl` emite un evento `AccessGranted` tras un check-in exitoso.
- **Consumidor**: `Engagement` escucha `AccessGranted` para disparar la asignación de la frase motivacional.
- **Broker**: Redis (vía Laravel Queues) gestiona la entrega.
- **Transaccionalidad**: Para garantizar la consistencia, utilizamos el **Patrón Outbox Transaccional**. El evento se almacena en la tabla `outbox_messages` dentro de la misma transacción de base de datos que el check-in. Un worker en segundo plano lo empuja al broker.

---

## 3. Capa Anti-Corrupción (ACL) e Inversión de Dependencias (DIP)

El módulo de `Engagement` consume una API externa (DummyJSON). Para evitar que los cambios en contratos externos afecten nuestro dominio:

1. **Puerto de Dominio**: Interfaz `QuoteProvider` definida en `Engagement\Domain`.
2. **Adaptador de Infraestructura**: `DummyJsonQuoteProvider` en `Engagement\Infrastructure\ExternalApi`.
3. **Aislamiento**: El dominio solo habla en términos de objetos de valor `MotivationalQuote`, nunca de JSON crudo de la API externa.

---

## 4. CQRS (Segregación de Responsabilidad de Comando y Consulta)

Para optimizar el Dashboard (lecturas O(1)):

- **Modelo de Escritura**: Tablas normalizadas (`check_ins`, `quotes`) optimizadas para transacciones ACID.
- **Modelo de Lectura**: Tabla desnormalizada `user_access_dashboard`.
- **Proyección**: El listener `AssignMotivationalQuote` actualiza el modelo de lectura cada vez que se asigna una nueva frase.

---

## 5. Tolerancia a Fallos y Resiliencia

- **Política de Reintentos**: Si la API externa falla, el consumidor utiliza un reintento exponencial (configurado en el listener con `$tries` y `$backoff`).
- **Dead Letter Queue (DLQ)**: Los eventos que fallan tras el máximo de reintentos se mueven a la tabla `failed_jobs` para revisión manual.
- **Aislamiento del Check-in**: Como la emisión del evento se registra en el Outbox (DB) y se procesa de forma asíncrona, el módulo `AccessControl` nunca se ve afectado por latencias o caídas del módulo `Engagement` o la API externa.

---

## 6. Estructura de Repositorio (Hexagonal)

```text
app/Modules/
├── AccessControl/
│   ├── Application/ (Comandos, Handlers)
│   ├── Domain/      (Entidades, Eventos, Interfaces de Repositorio)
│   └── Infrastructure/ (Repositorios Eloquent, Controladores)
├── Engagement/
│   ├── Application/ (Listeners, Handlers de Comando)
│   ├── Domain/      (Objetos de Valor, Interfaz QuoteProvider)
│   └── Infrastructure/ (Clientes HTTP, Proyectores, Eloquent)
└── Shared/ (Bus de Eventos, Outbox, Infraestructura Compartida)
```
