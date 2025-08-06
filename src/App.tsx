import React, { useState } from 'react';
import { 
  Phone, 
  Mail, 
  MapPin, 
  Facebook, 
  Twitter, 
  Instagram, 
  Linkedin, 
  Youtube,
  Menu,
  X,
  Search,
  Calendar,
  User,
  Clock,
  ArrowRight,
  ChevronDown,
  Shield,
  Users,
  BookOpen,
  Heart,
  DollarSign,
  CheckCircle
} from 'lucide-react';

function App() {
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

  const services = [
    {
      title: 'Assessoria Jurídica',
      description: 'Orientação e representação legal em questões trabalhistas e previdenciárias.',
      icon: Shield
    },
    {
      title: 'Negociação Coletiva',
      description: 'Representação em acordos e convenções coletivas de trabalho.',
      icon: Users
    },
    {
      title: 'Formação e Capacitação',
      description: 'Cursos e workshops para desenvolvimento profissional dos associados.',
      icon: BookOpen
    },
    {
      title: 'Saúde e Segurança',
      description: 'Fiscalização e orientação sobre condições de trabalho seguras.',
      icon: Heart
    },
    {
      title: 'Benefícios Sociais',
      description: 'Acesso a convênios médicos, odontológicos e outros benefícios.',
      icon: DollarSign
    },
    {
      title: 'Apoio Previdenciário',
      description: 'Auxílio em questões relacionadas à aposentadoria e benefícios do INSS.',
      icon: CheckCircle
    }
  ];

  const recentPosts = [
    {
      id: 1,
      title: 'Nova Convenção Coletiva Aprovada com Aumento Salarial de 8%',
      excerpt: 'Após intensas negociações, conseguimos aprovar uma convenção coletiva que garante reajuste salarial acima da inflação para todos os trabalhadores da categoria.',
      date: '15 de Janeiro, 2025',
      author: 'Diretoria Adagen',
      image: 'https://images.pexels.com/photos/3184291/pexels-photo-3184291.jpeg?auto=compress&cs=tinysrgb&w=400',
      category: 'Conquistas'
    },
    {
      id: 2,
      title: 'Curso Gratuito de Capacitação Profissional Abre Inscrições',
      excerpt: 'Estão abertas as inscrições para o curso de capacitação em gestão e liderança, voltado para o desenvolvimento profissional dos nossos associados.',
      date: '12 de Janeiro, 2025',
      author: 'Setor de Formação',
      image: 'https://images.pexels.com/photos/3184360/pexels-photo-3184360.jpeg?auto=compress&cs=tinysrgb&w=400',
      category: 'Educação'
    },
    {
      id: 3,
      title: 'Sindicato Conquista Melhores Condições de Trabalho em Empresa Local',
      excerpt: 'Através de negociação direta, conseguimos melhorar as condições de trabalho e implementar medidas de segurança mais rigorosas.',
      date: '10 de Janeiro, 2025',
      author: 'Departamento Jurídico',
      image: 'https://images.pexels.com/photos/3184465/pexels-photo-3184465.jpeg?auto=compress&cs=tinysrgb&w=400',
      category: 'Negociações'
    }
  ];

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Top Bar */}
      <div className="bg-blue-900 text-white py-2 hidden md:block">
        <div className="container mx-auto px-4">
          <div className="flex justify-between items-center text-sm">
            <div className="flex items-center space-x-6">
              <div className="flex items-center">
                <Phone className="w-4 h-4 mr-2" />
                <span>(11) 3456-7890</span>
              </div>
              <div className="flex items-center">
                <Mail className="w-4 h-4 mr-2" />
                <span>contato@adagensindicato.org.br</span>
              </div>
            </div>
            
            <div className="flex items-center space-x-3">
              <Facebook className="w-4 h-4 hover:text-blue-300 cursor-pointer transition-colors" />
              <Twitter className="w-4 h-4 hover:text-blue-300 cursor-pointer transition-colors" />
              <Instagram className="w-4 h-4 hover:text-blue-300 cursor-pointer transition-colors" />
              <Linkedin className="w-4 h-4 hover:text-blue-300 cursor-pointer transition-colors" />
              <Youtube className="w-4 h-4 hover:text-blue-300 cursor-pointer transition-colors" />
            </div>
          </div>
        </div>
      </div>

      {/* Header */}
      <header className="bg-white shadow-md sticky top-0 z-50">
        <div className="container mx-auto px-4">
          <div className="flex items-center justify-between py-4">
            {/* Logo */}
            <div className="flex items-center">
              <div className="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                <Shield className="w-8 h-8 text-white" />
              </div>
              <div>
                <h1 className="text-2xl font-bold text-blue-800">Adagen</h1>
                <p className="text-sm text-gray-600">Sindicato dos Trabalhadores</p>
              </div>
            </div>

            {/* Desktop Navigation */}
            <nav className="hidden lg:flex space-x-8">
              <a href="#" className="text-gray-700 hover:text-blue-600 font-medium transition-colors">Início</a>
              <div className="relative group">
                <a href="#" className="text-gray-700 hover:text-blue-600 font-medium transition-colors flex items-center">
                  Sobre <ChevronDown className="w-4 h-4 ml-1" />
                </a>
              </div>
              <a href="#" className="text-gray-700 hover:text-blue-600 font-medium transition-colors">Serviços</a>
              <a href="#" className="text-gray-700 hover:text-blue-600 font-medium transition-colors">Notícias</a>
              <a href="#" className="text-gray-700 hover:text-blue-600 font-medium transition-colors">Contato</a>
            </nav>

            {/* CTA Button */}
            <div className="hidden lg:block">
              <button className="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors">
                Fale Conosco
              </button>
            </div>

            {/* Mobile Menu Toggle */}
            <button 
              className="lg:hidden p-2 rounded-md text-gray-600 hover:text-blue-600"
              onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
            >
              {mobileMenuOpen ? <X className="w-6 h-6" /> : <Menu className="w-6 h-6" />}
            </button>
          </div>

          {/* Mobile Menu */}
          {mobileMenuOpen && (
            <div className="lg:hidden border-t border-gray-200 py-4">
              <nav className="space-y-2">
                <a href="#" className="block py-2 text-gray-700 hover:text-blue-600">Início</a>
                <a href="#" className="block py-2 text-gray-700 hover:text-blue-600">Sobre</a>
                <a href="#" className="block py-2 text-gray-700 hover:text-blue-600">Serviços</a>
                <a href="#" className="block py-2 text-gray-700 hover:text-blue-600">Notícias</a>
                <a href="#" className="block py-2 text-gray-700 hover:text-blue-600">Contato</a>
              </nav>
              <div className="mt-4 pt-4 border-t border-gray-200">
                <button className="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors">
                  Fale Conosco
                </button>
              </div>
            </div>
          )}
        </div>
      </header>

      {/* Hero Section */}
      <section className="bg-gradient-to-r from-blue-800 to-blue-600 text-white py-20">
        <div className="container mx-auto px-4">
          <div className="max-w-4xl mx-auto text-center">
            <h1 className="text-4xl md:text-6xl font-bold mb-6 leading-tight">
              Defendendo os Direitos dos{' '}
              <span className="bg-gradient-to-r from-blue-200 to-white bg-clip-text text-transparent">
                Trabalhadores
              </span>
            </h1>
            <p className="text-xl md:text-2xl text-blue-100 mb-8 leading-relaxed">
              Há mais de 30 anos lutando por melhores condições de trabalho, 
              salários justos e dignidade profissional.
            </p>
            <div className="flex flex-col sm:flex-row gap-4 justify-center">
              <button className="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 px-8 rounded-lg transition-colors text-lg">
                Nossos Serviços
              </button>
              <button className="bg-transparent border-2 border-white text-white hover:bg-white hover:text-blue-600 font-semibold py-4 px-8 rounded-lg transition-all text-lg">
                Fale Conosco
              </button>
            </div>
          </div>
        </div>
      </section>

      {/* Services Section */}
      <section className="py-20 bg-gray-50">
        <div className="container mx-auto px-4">
          <div className="text-center mb-16">
            <h2 className="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
              Como Podemos Ajudar
            </h2>
            <p className="text-xl text-gray-600 max-w-3xl mx-auto">
              Oferecemos uma ampla gama de serviços para proteger e defender os direitos dos nossos associados.
            </p>
          </div>
          
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {services.map((service, index) => {
              const IconComponent = service.icon;
              return (
                <div key={index} className="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                  <div className="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-6">
                    <IconComponent className="w-6 h-6 text-blue-600" />
                  </div>
                  <h3 className="text-xl font-bold text-gray-800 mb-4">{service.title}</h3>
                  <p className="text-gray-600 leading-relaxed">{service.description}</p>
                </div>
              );
            })}
          </div>
        </div>
      </section>

      {/* Latest News Section */}
      <section className="py-20 bg-white">
        <div className="container mx-auto px-4">
          <div className="text-center mb-16">
            <h2 className="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
              Últimas Notícias
            </h2>
            <p className="text-xl text-gray-600">
              Fique por dentro das principais novidades e conquistas do sindicato.
            </p>
          </div>
          
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {recentPosts.map((post) => (
              <article key={post.id} className="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 overflow-hidden">
                <div className="relative overflow-hidden">
                  <img 
                    src={post.image} 
                    alt={post.title}
                    className="w-full h-48 object-cover transform hover:scale-105 transition-transform duration-300"
                  />
                  <div className="absolute top-4 left-4">
                    <span className="inline-block px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-full">
                      {post.category}
                    </span>
                  </div>
                </div>
                
                <div className="p-6">
                  <div className="flex items-center text-sm text-gray-500 mb-3">
                    <Calendar className="w-4 h-4 mr-1" />
                    <time>{post.date}</time>
                  </div>
                  
                  <h3 className="text-xl font-bold text-gray-800 mb-3 leading-tight">
                    {post.title}
                  </h3>
                  
                  <p className="text-gray-600 mb-4 leading-relaxed">
                    {post.excerpt}
                  </p>
                  
                  <div className="flex items-center justify-between">
                    <div className="flex items-center text-sm text-gray-500">
                      <User className="w-4 h-4 mr-1" />
                      <span>Por {post.author}</span>
                    </div>
                    
                    <button className="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium transition-colors">
                      Leia mais
                      <ArrowRight className="w-4 h-4 ml-2" />
                    </button>
                  </div>
                </div>
              </article>
            ))}
          </div>
          
          <div className="text-center mt-12">
            <button className="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-8 rounded-lg transition-colors">
              Ver Todas as Notícias
            </button>
          </div>
        </div>
      </section>

      {/* CTA Section */}
      <section className="py-20 bg-blue-800 text-white">
        <div className="container mx-auto px-4 text-center">
          <h2 className="text-3xl md:text-4xl font-bold mb-6">
            Precisa de Ajuda?
          </h2>
          <p className="text-xl text-blue-100 mb-8 max-w-3xl mx-auto">
            Nossa equipe está pronta para orientar e defender seus direitos. 
            Entre em contato conosco e saiba como podemos ajudar.
          </p>
          <div className="flex flex-col sm:flex-row gap-4 justify-center">
            <button className="bg-transparent border-2 border-white text-white hover:bg-white hover:text-blue-800 font-semibold py-3 px-6 rounded-lg transition-all flex items-center justify-center">
              <Phone className="w-5 h-5 mr-2" />
              Ligar Agora
            </button>
            
            <button className="bg-white text-blue-800 hover:bg-blue-50 font-semibold py-3 px-6 rounded-lg transition-colors flex items-center justify-center">
              <Mail className="w-5 h-5 mr-2" />
              Enviar Email
            </button>
          </div>
        </div>
      </section>

      {/* Footer */}
      <footer className="bg-gray-900 text-white">
        <div className="py-12 border-b border-gray-700">
          <div className="container mx-auto px-4">
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
              {/* Company Info */}
              <div className="lg:col-span-2">
                <div className="flex items-center mb-6">
                  <div className="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                    <Shield className="w-8 h-8 text-white" />
                  </div>
                  <div>
                    <h3 className="text-2xl font-bold">Adagen Sindicato</h3>
                  </div>
                </div>
                
                <p className="text-gray-300 mb-6 leading-relaxed">
                  Sindicato comprometido com a defesa dos direitos dos trabalhadores e o desenvolvimento da categoria.
                </p>
                
                <div className="space-y-4">
                  <div className="flex items-start">
                    <MapPin className="w-5 h-5 mr-3 mt-1 text-blue-400 flex-shrink-0" />
                    <span className="text-gray-300">
                      Rua dos Trabalhadores, 123<br />
                      Centro - São Paulo, SP<br />
                      CEP: 01234-567
                    </span>
                  </div>
                  
                  <div className="flex items-center">
                    <Phone className="w-5 h-5 mr-3 text-blue-400" />
                    <span className="text-gray-300">(11) 3456-7890</span>
                  </div>
                  
                  <div className="flex items-center">
                    <Mail className="w-5 h-5 mr-3 text-blue-400" />
                    <a href="mailto:contato@adagensindicato.org.br" className="text-gray-300 hover:text-blue-400 transition-colors">
                      contato@adagensindicato.org.br
                    </a>
                  </div>
                </div>
                
                <div className="flex space-x-4 mt-6">
                  <div className="w-10 h-10 bg-blue-600 hover:bg-blue-500 rounded-full flex items-center justify-center transition-colors cursor-pointer">
                    <Facebook className="w-5 h-5 text-white" />
                  </div>
                  <div className="w-10 h-10 bg-blue-600 hover:bg-blue-500 rounded-full flex items-center justify-center transition-colors cursor-pointer">
                    <Twitter className="w-5 h-5 text-white" />
                  </div>
                  <div className="w-10 h-10 bg-blue-600 hover:bg-blue-500 rounded-full flex items-center justify-center transition-colors cursor-pointer">
                    <Instagram className="w-5 h-5 text-white" />
                  </div>
                  <div className="w-10 h-10 bg-blue-600 hover:bg-blue-500 rounded-full flex items-center justify-center transition-colors cursor-pointer">
                    <Linkedin className="w-5 h-5 text-white" />
                  </div>
                  <div className="w-10 h-10 bg-blue-600 hover:bg-blue-500 rounded-full flex items-center justify-center transition-colors cursor-pointer">
                    <Youtube className="w-5 h-5 text-white" />
                  </div>
                </div>
              </div>
              
              {/* Quick Links */}
              <div>
                <h4 className="text-lg font-semibold text-white mb-4">Links Rápidos</h4>
                <ul className="space-y-2">
                  <li><a href="#" className="text-gray-300 hover:text-blue-400 transition-colors">Sobre Nós</a></li>
                  <li><a href="#" className="text-gray-300 hover:text-blue-400 transition-colors">Nossos Serviços</a></li>
                  <li><a href="#" className="text-gray-300 hover:text-blue-400 transition-colors">Convenções</a></li>
                  <li><a href="#" className="text-gray-300 hover:text-blue-400 transition-colors">Benefícios</a></li>
                  <li><a href="#" className="text-gray-300 hover:text-blue-400 transition-colors">Contato</a></li>
                </ul>
              </div>
              
              {/* Services */}
              <div>
                <h4 className="text-lg font-semibold text-white mb-4">Serviços</h4>
                <ul className="space-y-2">
                  <li><a href="#" className="text-gray-300 hover:text-blue-400 transition-colors">Assessoria Jurídica</a></li>
                  <li><a href="#" className="text-gray-300 hover:text-blue-400 transition-colors">Negociação Coletiva</a></li>
                  <li><a href="#" className="text-gray-300 hover:text-blue-400 transition-colors">Formação</a></li>
                  <li><a href="#" className="text-gray-300 hover:text-blue-400 transition-colors">Saúde e Segurança</a></li>
                  <li><a href="#" className="text-gray-300 hover:text-blue-400 transition-colors">Previdência</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
        
        {/* Copyright */}
        <div className="py-6">
          <div className="container mx-auto px-4">
            <div className="flex flex-col md:flex-row justify-between items-center text-sm text-gray-400">
              <div className="mb-4 md:mb-0">
                <p>&copy; 2025 Adagen Sindicato. Todos os direitos reservados.</p>
              </div>
              
              <nav className="flex space-x-6">
                <a href="#" className="hover:text-blue-400 transition-colors">Política de Privacidade</a>
                <a href="#" className="hover:text-blue-400 transition-colors">Termos de Uso</a>
                <a href="#" className="hover:text-blue-400 transition-colors">Cookies</a>
              </nav>
            </div>
          </div>
        </div>
      </footer>
    </div>
  );
}

export default App;