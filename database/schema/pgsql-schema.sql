--
-- PostgreSQL database dump
--

\restrict RAEEkEXhTUxAzd4liCEkjrIWSkGIKkFVPmkaNZqVht4x6NapTIOJOCCfZScjQwq

-- Dumped from database version 14.23 (Ubuntu 14.23-0ubuntu0.22.04.1)
-- Dumped by pg_dump version 16.15 (Ubuntu 16.15-0ubuntu0.24.04.1)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Name: public; Type: SCHEMA; Schema: -; Owner: -
--

-- *not* creating schema, since initdb creates it


SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: categoria_gastos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.categoria_gastos (
    id bigint NOT NULL,
    slug character varying(255) NOT NULL,
    descripcion character varying(40) NOT NULL,
    estado_id bigint NOT NULL,
    user_id bigint NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    trial810 character(1)
);


--
-- Name: categoria_gastos_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.categoria_gastos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: categoria_gastos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.categoria_gastos_id_seq OWNED BY public.categoria_gastos.id;


--
-- Name: categorias; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.categorias (
    id bigint NOT NULL,
    slug character varying(255) NOT NULL,
    descripcion character varying(70) NOT NULL,
    estado_id bigint NOT NULL,
    user_id bigint NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    trial810 character(1)
);


--
-- Name: categorias_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.categorias_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: categorias_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.categorias_id_seq OWNED BY public.categorias.id;


--
-- Name: compra_detalles; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.compra_detalles (
    id bigint NOT NULL,
    fecha date NOT NULL,
    compra_id bigint NOT NULL,
    producto_id bigint NOT NULL,
    cantidad bigint NOT NULL,
    precio double precision NOT NULL,
    total double precision NOT NULL,
    estado_id bigint NOT NULL,
    user_id bigint NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    trial810 character(1)
);


--
-- Name: compra_detalles_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.compra_detalles_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: compra_detalles_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.compra_detalles_id_seq OWNED BY public.compra_detalles.id;


--
-- Name: compras; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.compras (
    id bigint NOT NULL,
    fecha date NOT NULL,
    total double precision DEFAULT 0,
    proveedor_id bigint NOT NULL,
    estado_id bigint NOT NULL,
    user_id bigint NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    trial810 character(1)
);


--
-- Name: compras_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.compras_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: compras_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.compras_id_seq OWNED BY public.compras.id;


--
-- Name: estados; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.estados (
    id bigint NOT NULL,
    slug character varying(255) NOT NULL,
    descripcion character varying(40) NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    trial810 character(1)
);


--
-- Name: estados_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.estados_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: estados_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.estados_id_seq OWNED BY public.estados.id;


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection text NOT NULL,
    queue text NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    trial810 character(1)
);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: ingresos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.ingresos (
    id bigint NOT NULL,
    slug character varying(255) NOT NULL,
    descripcion character varying(70) NOT NULL,
    estado_id bigint NOT NULL,
    user_id bigint NOT NULL,
    tipo_ingreso_id bigint NOT NULL,
    proveedor_id bigint NOT NULL,
    periodo_inicio date NOT NULL,
    total double precision NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    trial810 character(1)
);


--
-- Name: ingresos_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.ingresos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: ingresos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.ingresos_id_seq OWNED BY public.ingresos.id;


--
-- Name: instituciones; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.instituciones (
    id bigint NOT NULL,
    slug character varying(255) NOT NULL,
    descripcion character varying(70) NOT NULL,
    estado_id bigint NOT NULL,
    user_id bigint NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    trial810 character(1)
);


--
-- Name: instituciones_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.instituciones_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: instituciones_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.instituciones_id_seq OWNED BY public.instituciones.id;


--
-- Name: medio_pagos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.medio_pagos (
    id bigint NOT NULL,
    slug character varying(255) NOT NULL,
    descripcion character varying(40) NOT NULL,
    estado_id bigint NOT NULL,
    user_id bigint NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    trial810 character(1)
);


--
-- Name: medio_pagos_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.medio_pagos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: medio_pagos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.medio_pagos_id_seq OWNED BY public.medio_pagos.id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL,
    trial810 character(1)
);


--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: movimiento_detalles; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.movimiento_detalles (
    id bigint NOT NULL,
    periodo date NOT NULL,
    total double precision NOT NULL,
    user1_porcentaje double precision NOT NULL,
    user1_monto double precision NOT NULL,
    user2_porcentaje double precision,
    user2_monto double precision,
    user3_porcentaje double precision,
    user3_monto double precision,
    user4_porcentaje double precision,
    user4_monto double precision,
    user5_porcentaje double precision,
    user5_monto double precision,
    movimiento_id bigint NOT NULL,
    estado_id bigint NOT NULL,
    user_id bigint NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    observacion character varying(255),
    trial813 character(1)
);


--
-- Name: movimiento_detalles_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.movimiento_detalles_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: movimiento_detalles_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.movimiento_detalles_id_seq OWNED BY public.movimiento_detalles.id;


--
-- Name: movimientos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.movimientos (
    id bigint NOT NULL,
    slug character varying(255) NOT NULL,
    descripcion character varying(70) NOT NULL,
    estado_id bigint NOT NULL,
    user_id bigint NOT NULL,
    tipo_gasto_id bigint NOT NULL,
    categoria_gasto_id bigint NOT NULL,
    proveedor_id bigint NOT NULL,
    medio_pago_id bigint NOT NULL,
    plazo bigint NOT NULL,
    periodo_inicio date NOT NULL,
    periodo_termino date,
    dia_vence bigint NOT NULL,
    total double precision NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    fecha date,
    trial810 character(1)
);


--
-- Name: movimientos_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.movimientos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: movimientos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.movimientos_id_seq OWNED BY public.movimientos.id;


--
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp without time zone,
    trial813 character(1)
);


--
-- Name: password_resets; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.password_resets (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp without time zone,
    trial813 character(1)
);


--
-- Name: personal_access_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.personal_access_tokens (
    id bigint NOT NULL,
    tokenable_type character varying(255) NOT NULL,
    tokenable_id bigint NOT NULL,
    name character varying(255) NOT NULL,
    token character varying(64) NOT NULL,
    abilities text,
    last_used_at timestamp without time zone,
    expires_at timestamp without time zone,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    trial813 character(1)
);


--
-- Name: productos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.productos (
    id bigint NOT NULL,
    slug character varying(255) NOT NULL,
    descripcion character varying(70) NOT NULL,
    categoria_id bigint NOT NULL,
    proveedor_id bigint NOT NULL,
    precio double precision NOT NULL,
    estado_id bigint NOT NULL,
    user_id bigint NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    trial810 character(1)
);


--
-- Name: productos_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.productos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: productos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.productos_id_seq OWNED BY public.productos.id;


--
-- Name: proveedores; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.proveedores (
    id bigint NOT NULL,
    slug character varying(255) NOT NULL,
    descripcion character varying(40) NOT NULL,
    estado_id bigint NOT NULL,
    user_id bigint NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    trial810 character(1)
);


--
-- Name: proveedores_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.proveedores_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: proveedores_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.proveedores_id_seq OWNED BY public.proveedores.id;


--
-- Name: saldos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.saldos (
    id bigint NOT NULL,
    fecha date NOT NULL,
    descripcion character varying(70) NOT NULL,
    institucion_id bigint NOT NULL,
    user_id bigint NOT NULL,
    estado_id bigint NOT NULL,
    monto double precision NOT NULL,
    diferencia double precision,
    variacion double precision,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    trial813 character(1)
);


--
-- Name: saldos_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.saldos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: saldos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.saldos_id_seq OWNED BY public.saldos.id;


--
-- Name: sessions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id bigint,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL,
    trial813 character(1)
);


--
-- Name: tipo_gastos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.tipo_gastos (
    id bigint NOT NULL,
    slug character varying(255) NOT NULL,
    descripcion character varying(40) NOT NULL,
    estado_id bigint NOT NULL,
    user_id bigint NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    trial810 character(1)
);


--
-- Name: tipo_gastos_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.tipo_gastos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: tipo_gastos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.tipo_gastos_id_seq OWNED BY public.tipo_gastos.id;


--
-- Name: tipo_ingresos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.tipo_ingresos (
    id bigint NOT NULL,
    slug character varying(255) NOT NULL,
    descripcion character varying(40) NOT NULL,
    estado_id bigint NOT NULL,
    user_id bigint NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    trial813 character(1)
);


--
-- Name: tipo_ingresos_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.tipo_ingresos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: tipo_ingresos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.tipo_ingresos_id_seq OWNED BY public.tipo_ingresos.id;


--
-- Name: user_accesos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.user_accesos (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    user_invitado_id bigint NOT NULL,
    campo character varying(40) NOT NULL,
    estado_id bigint NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    trial816 character(1)
);


--
-- Name: user_accesos_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.user_accesos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: user_accesos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.user_accesos_id_seq OWNED BY public.user_accesos.id;


--
-- Name: users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    apellido character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    suscribir character varying(1) DEFAULT 'n'::character varying NOT NULL,
    email_verified_at timestamp without time zone,
    password character varying(255) NOT NULL,
    remember_token character varying(100),
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    trial807 character(1)
);


--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: categoria_gastos id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.categoria_gastos ALTER COLUMN id SET DEFAULT nextval('public.categoria_gastos_id_seq'::regclass);


--
-- Name: categorias id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.categorias ALTER COLUMN id SET DEFAULT nextval('public.categorias_id_seq'::regclass);


--
-- Name: compra_detalles id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.compra_detalles ALTER COLUMN id SET DEFAULT nextval('public.compra_detalles_id_seq'::regclass);


--
-- Name: compras id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.compras ALTER COLUMN id SET DEFAULT nextval('public.compras_id_seq'::regclass);


--
-- Name: estados id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.estados ALTER COLUMN id SET DEFAULT nextval('public.estados_id_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: ingresos id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ingresos ALTER COLUMN id SET DEFAULT nextval('public.ingresos_id_seq'::regclass);


--
-- Name: instituciones id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.instituciones ALTER COLUMN id SET DEFAULT nextval('public.instituciones_id_seq'::regclass);


--
-- Name: medio_pagos id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.medio_pagos ALTER COLUMN id SET DEFAULT nextval('public.medio_pagos_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: movimiento_detalles id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimiento_detalles ALTER COLUMN id SET DEFAULT nextval('public.movimiento_detalles_id_seq'::regclass);


--
-- Name: movimientos id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimientos ALTER COLUMN id SET DEFAULT nextval('public.movimientos_id_seq'::regclass);


--
-- Name: productos id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.productos ALTER COLUMN id SET DEFAULT nextval('public.productos_id_seq'::regclass);


--
-- Name: proveedores id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.proveedores ALTER COLUMN id SET DEFAULT nextval('public.proveedores_id_seq'::regclass);


--
-- Name: saldos id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.saldos ALTER COLUMN id SET DEFAULT nextval('public.saldos_id_seq'::regclass);


--
-- Name: tipo_gastos id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tipo_gastos ALTER COLUMN id SET DEFAULT nextval('public.tipo_gastos_id_seq'::regclass);


--
-- Name: tipo_ingresos id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tipo_ingresos ALTER COLUMN id SET DEFAULT nextval('public.tipo_ingresos_id_seq'::regclass);


--
-- Name: user_accesos id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.user_accesos ALTER COLUMN id SET DEFAULT nextval('public.user_accesos_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Name: categoria_gastos pk_categoria_gastos; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.categoria_gastos
    ADD CONSTRAINT pk_categoria_gastos PRIMARY KEY (id);


--
-- Name: categorias pk_categorias; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.categorias
    ADD CONSTRAINT pk_categorias PRIMARY KEY (id);


--
-- Name: compra_detalles pk_compra_detalles; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.compra_detalles
    ADD CONSTRAINT pk_compra_detalles PRIMARY KEY (id);


--
-- Name: compras pk_compras; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.compras
    ADD CONSTRAINT pk_compras PRIMARY KEY (id);


--
-- Name: estados pk_estados; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.estados
    ADD CONSTRAINT pk_estados PRIMARY KEY (id);


--
-- Name: failed_jobs pk_failed_jobs; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT pk_failed_jobs PRIMARY KEY (id);


--
-- Name: ingresos pk_ingresos; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ingresos
    ADD CONSTRAINT pk_ingresos PRIMARY KEY (id);


--
-- Name: instituciones pk_instituciones; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.instituciones
    ADD CONSTRAINT pk_instituciones PRIMARY KEY (id);


--
-- Name: medio_pagos pk_medio_pagos; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.medio_pagos
    ADD CONSTRAINT pk_medio_pagos PRIMARY KEY (id);


--
-- Name: migrations pk_migrations; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT pk_migrations PRIMARY KEY (id);


--
-- Name: movimiento_detalles pk_movimiento_detalles; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimiento_detalles
    ADD CONSTRAINT pk_movimiento_detalles PRIMARY KEY (id);


--
-- Name: movimientos pk_movimientos; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimientos
    ADD CONSTRAINT pk_movimientos PRIMARY KEY (id);


--
-- Name: productos pk_productos; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.productos
    ADD CONSTRAINT pk_productos PRIMARY KEY (id);


--
-- Name: proveedores pk_proveedores; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.proveedores
    ADD CONSTRAINT pk_proveedores PRIMARY KEY (id);


--
-- Name: saldos pk_saldos; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.saldos
    ADD CONSTRAINT pk_saldos PRIMARY KEY (id);


--
-- Name: tipo_gastos pk_tipo_gastos; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tipo_gastos
    ADD CONSTRAINT pk_tipo_gastos PRIMARY KEY (id);


--
-- Name: tipo_ingresos pk_tipo_ingresos; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tipo_ingresos
    ADD CONSTRAINT pk_tipo_ingresos PRIMARY KEY (id);


--
-- Name: user_accesos pk_user_accesos; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.user_accesos
    ADD CONSTRAINT pk_user_accesos PRIMARY KEY (id);


--
-- Name: users pk_users; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT pk_users PRIMARY KEY (id);


--
-- Name: categoria_gastos_user_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX categoria_gastos_user_idx ON public.categoria_gastos USING btree (user_id);


--
-- Name: compra_det_compra_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX compra_det_compra_idx ON public.compra_detalles USING btree (compra_id);


--
-- Name: failed_jobs_uuid_unique; Type: INDEX; Schema: public; Owner: -
--

CREATE UNIQUE INDEX failed_jobs_uuid_unique ON public.failed_jobs USING btree (uuid);


--
-- Name: ing_user_periodo_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX ing_user_periodo_idx ON public.ingresos USING btree (user_id, periodo_inicio);


--
-- Name: md_movimiento_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX md_movimiento_idx ON public.movimiento_detalles USING btree (movimiento_id);


--
-- Name: md_user_periodo_estado_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX md_user_periodo_estado_idx ON public.movimiento_detalles USING btree (user_id, periodo, estado_id);


--
-- Name: medio_pagos_user_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX medio_pagos_user_idx ON public.medio_pagos USING btree (user_id);


--
-- Name: mov_user_estado_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX mov_user_estado_idx ON public.movimientos USING btree (user_id, estado_id);


--
-- Name: password_resets_email_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX password_resets_email_index ON public.password_resets USING btree (email);


--
-- Name: proveedores_user_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX proveedores_user_idx ON public.proveedores USING btree (user_id);


--
-- Name: saldos_user_fecha_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX saldos_user_fecha_idx ON public.saldos USING btree (user_id, fecha);


--
-- Name: tipo_gastos_user_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX tipo_gastos_user_idx ON public.tipo_gastos USING btree (user_id);


--
-- Name: tipo_ingresos_user_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX tipo_ingresos_user_idx ON public.tipo_ingresos USING btree (user_id);


--
-- Name: ua_invitado_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX ua_invitado_idx ON public.user_accesos USING btree (user_invitado_id);


--
-- Name: users_email_unique; Type: INDEX; Schema: public; Owner: -
--

CREATE UNIQUE INDEX users_email_unique ON public.users USING btree (email);


--
-- Name: categoria_gastos categoria_gastos_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.categoria_gastos
    ADD CONSTRAINT categoria_gastos_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: categorias categorias_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.categorias
    ADD CONSTRAINT categorias_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: compra_detalles compra_detalles_compra_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.compra_detalles
    ADD CONSTRAINT compra_detalles_compra_id_foreign FOREIGN KEY (compra_id) REFERENCES public.compras(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: compra_detalles compra_detalles_producto_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.compra_detalles
    ADD CONSTRAINT compra_detalles_producto_id_foreign FOREIGN KEY (producto_id) REFERENCES public.productos(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: compra_detalles compra_detalles_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.compra_detalles
    ADD CONSTRAINT compra_detalles_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: compras compras_proveedor_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.compras
    ADD CONSTRAINT compras_proveedor_id_foreign FOREIGN KEY (proveedor_id) REFERENCES public.proveedores(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: compras compras_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.compras
    ADD CONSTRAINT compras_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: instituciones instituciones_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.instituciones
    ADD CONSTRAINT instituciones_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: medio_pagos medio_pagos_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.medio_pagos
    ADD CONSTRAINT medio_pagos_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: movimiento_detalles movimiento_detalles_movimiento_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimiento_detalles
    ADD CONSTRAINT movimiento_detalles_movimiento_id_foreign FOREIGN KEY (movimiento_id) REFERENCES public.movimientos(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: movimiento_detalles movimiento_detalles_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimiento_detalles
    ADD CONSTRAINT movimiento_detalles_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: movimientos movimientos_categoria_gasto_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimientos
    ADD CONSTRAINT movimientos_categoria_gasto_id_foreign FOREIGN KEY (categoria_gasto_id) REFERENCES public.categoria_gastos(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: movimientos movimientos_medio_pago_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimientos
    ADD CONSTRAINT movimientos_medio_pago_id_foreign FOREIGN KEY (medio_pago_id) REFERENCES public.medio_pagos(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: movimientos movimientos_proveedor_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimientos
    ADD CONSTRAINT movimientos_proveedor_id_foreign FOREIGN KEY (proveedor_id) REFERENCES public.proveedores(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: movimientos movimientos_tipo_gasto_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimientos
    ADD CONSTRAINT movimientos_tipo_gasto_id_foreign FOREIGN KEY (tipo_gasto_id) REFERENCES public.tipo_gastos(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: movimientos movimientos_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimientos
    ADD CONSTRAINT movimientos_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: productos productos_categoria_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.productos
    ADD CONSTRAINT productos_categoria_id_foreign FOREIGN KEY (categoria_id) REFERENCES public.categorias(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: productos productos_proveedor_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.productos
    ADD CONSTRAINT productos_proveedor_id_foreign FOREIGN KEY (proveedor_id) REFERENCES public.proveedores(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: productos productos_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.productos
    ADD CONSTRAINT productos_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: proveedores proveedores_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.proveedores
    ADD CONSTRAINT proveedores_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: saldos saldos_institucion_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.saldos
    ADD CONSTRAINT saldos_institucion_id_foreign FOREIGN KEY (institucion_id) REFERENCES public.instituciones(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: saldos saldos_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.saldos
    ADD CONSTRAINT saldos_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: tipo_gastos tipo_gastos_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tipo_gastos
    ADD CONSTRAINT tipo_gastos_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: tipo_ingresos tipo_ingresos_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tipo_ingresos
    ADD CONSTRAINT tipo_ingresos_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- Name: user_accesos user_accesos_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.user_accesos
    ADD CONSTRAINT user_accesos_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON UPDATE RESTRICT ON DELETE RESTRICT;


--
-- PostgreSQL database dump complete
--

\unrestrict RAEEkEXhTUxAzd4liCEkjrIWSkGIKkFVPmkaNZqVht4x6NapTIOJOCCfZScjQwq

--
-- PostgreSQL database dump
--

\restrict gRtrn2VUh1g2lFhmrg9XaGEeAQbimSDA5NNefA5cnA1h80PPattd1M954MiOWab

-- Dumped from database version 14.23 (Ubuntu 14.23-0ubuntu0.22.04.1)
-- Dumped by pg_dump version 16.15 (Ubuntu 16.15-0ubuntu0.24.04.1)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.migrations (id, migration, batch, trial810) FROM stdin;
4	2014_10_12_000000_create_users_table	1	T
5	2014_10_12_100000_create_password_resets_table	1	T
6	2019_08_19_000000_create_failed_jobs_table	1	T
13	2021_05_30_165113_create_estados_table	2	T
15	2021_05_30_173826_create_tipo_gastos_table	3	T
17	2021_05_30_203622_create_categoria_gastos_table	4	T
18	2021_05_30_230624_create_proveedores_table	5	T
19	2021_05_30_232833_create_medio_pagos_table	6	T
20	2021_05_30_234901_create_movimientos_table	7	T
22	2021_05_31_114037_create_movimiento_detalles_table	8	T
23	2021_06_01_091254_create_user_accesos_table	9	T
24	2021_06_01_150227_create_instituciones_table	10	T
25	2021_06_01_165156_create_saldos_table	11	T
\.


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.migrations_id_seq', 25, true);


--
-- PostgreSQL database dump complete
--

\unrestrict gRtrn2VUh1g2lFhmrg9XaGEeAQbimSDA5NNefA5cnA1h80PPattd1M954MiOWab

