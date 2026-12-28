SET NAMES utf8mb4;

INSERT INTO destinos (nome, pais, descricao, folheto) VALUES
('Paris', 'França', 'Sete noites na Cidade Luz com city tour, cruzeiro no Sena e hospedagem central.', 'folhetos/paris.pdf'),
('Rio de Janeiro', 'Brasil', 'Cinco noites entre praia e montanha, com Pão de Açúcar e Cristo Redentor.', 'folhetos/rio.pdf'),
('Lisboa', 'Portugal', 'Seis noites em Lisboa com bate-volta a Sintra, Cascais e Belém.', 'folhetos/lisboa.pdf');

INSERT INTO pacotes (destino_id, titulo, preco, noites) VALUES
(1, 'Paris Clássico', 8490.00, 7),
(1, 'Paris Romântico', 9790.00, 7),
(2, 'Rio Essencial', 3290.00, 5),
(3, 'Lisboa e Sintra', 6890.00, 6);

INSERT INTO reservas (codigo, cliente, email, pacote_id, status) VALUES
('VYG-2026-0001', 'Marina Costa', 'marina.costa@example.com', 1, 'CONFIRMADA'),
('VYG-2026-0002', 'Rafael Lima', 'rafael.lima@example.com', 3, 'PENDENTE'),
('VYG-2026-0003', 'Helena Duarte', 'helena.duarte@example.com', 4, 'CONFIRMADA');

INSERT INTO staff (usuario, nome, email, cargo) VALUES
('ops', 'Equipe de Operações', 'ops@voyage.local', 'Operações'),
('atendente', 'Equipe de Atendimento', 'atendente@voyage.local', 'Atendimento');
