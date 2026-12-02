-- Execute no SQL Editor do Supabase
create table products (
  id bigint generated always as identity primary key,
  name text not null,
  description text default '',
  price numeric(10,2) not null check (price >= 0),
  image_url text,
  category text default 'Geral',
  stock int not null default 0,
  active boolean not null default true,
  created_at timestamptz default now()
);

create table orders (
  id bigint generated always as identity primary key,
  customer_name text not null,
  email text not null,
  payment_method text not null,
  total numeric(10,2) not null,
  status text not null default 'pendente',
  created_at timestamptz default now()
);

create table order_items (
  id bigint generated always as identity primary key,
  order_id bigint references orders(id) on delete cascade,
  product_id bigint,
  name text not null,
  price numeric(10,2) not null,
  quantity int not null
);

-- RLS ligado: o PHP acessa com a service_role key (somente no servidor)
alter table products enable row level security;
alter table orders enable row level security;
alter table order_items enable row level security;

insert into products (name, description, price, category, stock) values
('Fone Bluetooth Pro', 'Cancelamento de ruído e 30h de bateria.', 299.90, 'Eletrônicos', 25),
('Teclado Mecânico', 'Switches táteis, layout ABNT2 e iluminação.', 349.00, 'Eletrônicos', 15),
('Mochila Urbana', 'Impermeável, com compartimento para notebook.', 189.90, 'Acessórios', 40),
('Garrafa Térmica 750ml', 'Mantém a temperatura por até 24 horas.', 79.90, 'Casa', 60),
('Luminária de Mesa LED', 'Três intensidades e carregador USB.', 129.00, 'Casa', 30),
('Mouse Sem Fio', 'Sensor de 1600 DPI e bateria de longa duração.', 99.90, 'Eletrônicos', 50);
