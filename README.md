# Tema WordPress - Adagen Sindicato

Tema WordPress customizado desenvolvido com Tailwind CSS para o Sindicato Adagen.

## Características

- **Design Responsivo**: Otimizado para desktop, tablet e mobile
- **Tailwind CSS**: Framework CSS utilitário para estilização rápida
- **HTML Semântico**: Estrutura acessível e SEO-friendly
- **Performance Otimizada**: Carregamento rápido e otimizações de performance
- **Customizável**: Opções de personalização via WordPress Customizer

## Estrutura de Arquivos

```
├── style.css                 # Arquivo principal do tema
├── functions.php            # Funções e configurações do tema
├── index.php               # Template principal
├── front-page.php          # Template da página inicial
├── header.php              # Cabeçalho
├── footer.php              # Rodapé
├── sidebar.php             # Barra lateral
├── page.php                # Template para páginas
├── single.php              # Template para posts
├── archive.php             # Template para arquivos
├── tailwind.config.js      # Configuração do Tailwind
├── package.json            # Dependências NPM
├── assets/
│   ├── js/
│   │   └── main.js         # JavaScript principal
│   ├── css/                # CSS adicional
│   └── images/             # Imagens do tema
└── inc/
    └── custom-walker.php   # Walker customizado para menus
```

## Instalação

1. **Upload do Tema**
   - Faça upload da pasta do tema para `/wp-content/themes/`
   - Ou instale via painel do WordPress

2. **Ativação**
   - Acesse Aparência > Temas no painel do WordPress
   - Ative o tema "Adagen Sindicato"

3. **Configuração do Tailwind CSS**
   ```bash
   npm install
   npm run build
   ```

## Configuração

### Customizer do WordPress

Acesse **Aparência > Personalizar** para configurar:

- **Informações de Contato**
  - Telefone
  - Email
  - Endereço
  - Redes sociais (Facebook, Twitter, Instagram, LinkedIn, YouTube)

- **Logo**
  - Upload do logo personalizado

- **Menus**
  - Menu Principal
  - Menu do Rodapé

### Áreas de Widgets

O tema inclui as seguintes áreas de widgets:

- **Sidebar Principal**: Barra lateral das páginas
- **Rodapé - Coluna 1**: Primeira coluna do rodapé
- **Rodapé - Coluna 2**: Segunda coluna do rodapé
- **Rodapé - Coluna 3**: Terceira coluna do rodapé

## Funcionalidades

### Templates Incluídos

- **Página Inicial (front-page.php)**: Layout especial com hero section e serviços
- **Páginas (page.php)**: Template para páginas estáticas
- **Posts (single.php)**: Template para posts individuais com compartilhamento
- **Arquivo (archive.php)**: Template para categorias, tags e arquivos
- **Header (header.php)**: Cabeçalho com menu responsivo
- **Footer (footer.php)**: Rodapé com widgets e informações de contato

### Características Técnicas

- **Responsivo**: Design adaptável para todos os dispositivos
- **SEO Otimizado**: Estrutura semântica e meta tags
- **Performance**: Lazy loading, otimização de imagens
- **Acessibilidade**: ARIA labels e navegação por teclado
- **Cross-browser**: Compatível com navegadores modernos

### JavaScript

- Menu mobile responsivo
- Scroll suave para âncoras
- Botão "voltar ao topo"
- Formulário de newsletter
- Contador de visualizações de posts

## Personalização

### Cores

As cores podem ser personalizadas no arquivo `tailwind.config.js`:

```javascript
colors: {
  'adagen': {
    50: '#eff6ff',
    // ... outras tonalidades
    900: '#1e3a8a',
  }
}
```

### Fontes

Para alterar as fontes, edite o `tailwind.config.js`:

```javascript
fontFamily: {
  'sans': ['Inter', 'system-ui', 'sans-serif'],
  'heading': ['Inter', 'system-ui', 'sans-serif'],
}
```

### Estilos Customizados

Adicione estilos personalizados no arquivo `style.css` usando as classes do Tailwind.

## Suporte

Para suporte e customizações adicionais, entre em contato com a equipe de desenvolvimento.

## Tecnologias Utilizadas

- **WordPress**: CMS
- **PHP**: Linguagem de programação
- **Tailwind CSS**: Framework CSS
- **JavaScript/jQuery**: Interatividade
- **HTML5**: Estrutura semântica
- **CSS3**: Estilização avançada

## Licença

Este tema foi desenvolvido especificamente para o Sindicato Adagen.