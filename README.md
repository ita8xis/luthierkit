# LuthierKit

Plugin WordPress open source para luthierias, oficinas de instrumentos e profissionais que trabalham com manutenção e regulagem.

## Objetivo

O LuthierKit busca oferecer uma base simples e extensível para:

- cadastrar instrumentos;
- cadastrar serviços;
- receber solicitações de orçamento;
- organizar informações de clientes e instrumentos;
- criar integrações futuras com WhatsApp, e-mail e agenda.

## Status

**Versão 0.1.0 — protótipo inicial.**

Este projeto está em desenvolvimento e aceita sugestões, issues e pull requests.

## Instalação

1. Baixe ou clone este repositório.
2. Coloque a pasta `luthierkit` em `wp-content/plugins/`.
3. Ative o plugin em **Plugins > Plugins instalados**.
4. No painel do WordPress, cadastre seus serviços.
5. Crie uma página e use o shortcode:

```text
[luthierkit_servicos]
```

Para o formulário de orçamento:

```text
[luthierkit_orcamento]
```

## Segurança e privacidade

O projeto usa nonces do WordPress, sanitização de entradas e escaping de saída nas áreas implementadas.

Antes de usar em produção, faça revisão de segurança e adequação à LGPD, especialmente se forem adicionados dados pessoais, integrações externas ou automações.

## Roadmap

- [ ] Integração opcional com WhatsApp
- [ ] Status do orçamento: recebido, avaliação, aprovado, concluído
- [ ] Cadastro detalhado do instrumento
- [ ] Histórico de manutenção
- [ ] Página pública de acompanhamento
- [ ] Exportação de orçamento em PDF
- [ ] Integração com agenda
- [ ] Testes automatizados
- [ ] Traduções PT-BR / EN / ES
- [ ] Documentação para contribuidores

## Como contribuir

1. Faça um fork.
2. Crie uma branch para sua alteração.
3. Explique a mudança no pull request.
4. Sempre que possível, inclua testes ou documentação.
5. Respeite o código e a privacidade dos usuários.

## Licença

GPL-2.0-or-later. Consulte o arquivo `LICENSE`.

## Autor

Projeto comunitário iniciado para criar ferramentas abertas para o ecossistema de luthieria e música.
