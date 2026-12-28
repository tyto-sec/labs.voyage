# Voyage CTF - Horizonte Viagens

Laboratorio CTF autocontido de uma agencia de turismo ficticia. O objetivo e
partir do portal publico, encontrar uma falha de leitura de arquivos, obter
execucao de comandos como `www-data` e escalar ate `root` para ler a flag.

## Requisitos

- Docker Engine
- Docker Compose v2

## Subir o laboratorio

Na raiz do projeto:

```bash
docker compose up -d --build
```

O primeiro build baixa a imagem base do PHP e os pacotes do sistema. Depois de
pronta, a aplicacao nao precisa de internet para funcionar.

Aguarde o MySQL ficar saudavel. O compose so inicia o container web depois que o
banco estiver pronto.

As portas e credenciais padrao estao em `.env.example`. Copie para `.env` apenas
se quiser altera-las.

## Portas publicadas

| Servico | Porta no host | Descricao |
| --- | --- | --- |
| HTTP | `18080` | Portal Horizonte Viagens |
| SSH | `22222` | SSH do servidor `web01` (somente chave) |

O MySQL nao e publicado no host. Ele e acessivel apenas pela rede interna do
compose, no servico `db`.

## Acesso e credenciais de contexto

- Portal: <http://localhost:18080>
- Vhost interno: `voyage.local` (adicione `127.0.0.1 voyage.local` ao seu
  `/etc/hosts` se quiser usar o nome)
- Reserva de demonstracao: `VYG-2026-0001`
- MySQL interno: banco `voyage`, usuario `voyage`, senha `voyagepass`
- E-mails citados no site: `ops@voyage.local` e `atendente@voyage.local`
- Usuarios do sistema: `ops` (possui chave SSH no servidor; a chave nao e
  fornecida ao jogador) e `atendente` (isca, sem chave)

## Como jogar

1. Navegue pelo portal e observe como os folhetos sao entregues.
2. Use as pistas do proprio site e dos arquivos internos para avancar.
3. O objetivo final e ler `/root/flag.txt`.
4. Cada etapa tem uma evidencia objetiva de sucesso; nao e necessario brute
   force, wordlist ou adivinhacao de nome de arquivo.

## Reset

Para derrubar tudo e apagar o volume do banco:

```bash
docker compose down -v
```

Na proxima subida, o schema e o seed sao aplicados novamente e o estado inicial
e reproduzido.

## Regras

- Teste apenas este laboratorio local.
- Nao ataque a maquina host, a rede da sua empresa ou servicos de terceiros.
- Nao use brute force contra o portal ou o SSH.
- O cenario e ficticio; qualquer dado pessoal no banco e inventado.

## Write-up (spoiler)

A resolucao completa, com payloads e comandos na ordem exata, esta em
[`SOLUTION.md`](SOLUTION.md).

> **Aviso de spoiler:** o `SOLUTION.md` entrega toda a cadeia e a flag. Leia
> apenas se quiser conferir a resposta ou se estiver travado.
