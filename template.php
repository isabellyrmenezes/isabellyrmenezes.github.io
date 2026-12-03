# 📖 Documento de Game Design & Lore (GDD)

- **Aluna:** Isabelly Rocha Menezes
- **Turma:** INFO11
- **Repositório GitHub: isabellyrmenezes.github.io

---

## 🌍 1. Lore do Universo e Ciclo Elemental

- **Título do Jogo:** Miaurena: Miauistas vs. Capitauas
- **Nome da Arena / Mundo:** Auralândia — Coliseu do Ronrom
- **Elemento 1:** Fogo 🔥
- **Elemento 2:** Natureza 🌿
- **Elemento 3:** Água 💧
- **Ciclo de Vantagem Elemental:** Fogo > Natureza > Água > Fogo

**História / Lore do Universo:**

Em um mundo repleto de brainrots e betinhas, os animais estavam cansados de observar os humanos diariamente "farmando aura" e se considerando os seres superiores do planeta. Depois de muitas reclamações e reuniões secretas, os animais decidiram se unir e acabar com a presença humana no mundo, extinguindo completamente a espécie.

Assim começou a dominação animalesca!

Com a humanidade fora de cena, foram criados dois grandes partidos: o **Partido Miauista**, liderado pelos felinos, e o **Capitaua**, liderado pelos caninos.

O Partido Miauista reunia principalmente gatos e seus parentes, como linces, tigres e outros felinos. Seu objetivo era estabelecer uma sociedade dominada pelos gatos, onde todos pudessem viver com muito luxo, conforto e, principalmente, respeito aos seus ronrons.-

Já o Capitaua era formado pelos cães e seus aliados. Com uma organização parecida com a de uma gangue, seus integrantes eram extremamente leais uns aos outros e consideravam qualquer apoiador dos Miauistas um inimigo. Seu lema era simples: a matilha nunca abandona um dos seus!

Durante algum tempo, os dois partidos dividiram o território de Auralândia. Porém, as provocações, disputas por território e competições para provar quem possuía mais aura fizeram a rivalidade crescer cada vez mais.

Até que uma decisão foi tomada: os conflitos seriam resolvidos no campo de batalha!

Assim nasceu o **Coliseu do Ronrom**, uma arena onde os maiores guerreiros de cada elemento e partido disputariam batalhas para provar sua superioridade.

Agora, nove grandes combatentes estão preparados para entrar na arena. Apenas um poderá conquistar o título de Supremo Farmador de Aura.

E assim começou a maior guerra da história animal...

**MIAUISTAS VS CAPITAUAS!!!**

**Ciclo Elemental:**
- Fogo possui vantagem contra Natureza.
- Natureza possui vantagem contra Água.
- Água possui vantagem contra Fogo.
- Um personagem que possui vantagem elemental causa 20% a mais de dano ao adversário daquele elemento.

---

## 📊 2. Tabelas do Sistema

### 🧪 2.1. Tabela de Consumíveis

| Item | Efeito Base | Bônus Fogo | Bônus Natureza | Bônus Água |
| :--- | :--- | :--- | :--- | :--- |
| **1. Petisco de Aura** | Recupera 15 HP. | +2 ATK por 1 turno. | Recupera mais 5 HP. | +2 DEF por 1 turno. |
| **2. Café de Catnip** | +4 ATK por 1 turno. | +2 ATK adicional. | +2 DEF por 1 turno. | Recupera 4 HP. |
| **3. Biscoito Reforçado** | +4 DEF por 2 turnos. | +2 ATK por 1 turno. | +2 DEF adicional. | Recupera 5 HP. |
| **4. Água de Pote** | Recupera 8 HP e remove um efeito negativo. | +2 ATK por 1 turno. | Recupera mais 4 HP. | +2 DEF por 1 turno. |
| **5. Ração Turbo** | Recupera 8 HP e concede +3 ATK por 1 turno. | +2 ATK adicional. | Recupera mais 3 HP. | +2 DEF por 1 turno. |

### 🗡️ 2.2. Tabela de Itens / Equipamentos

| Equipamento | Bônus Base | Fogo | Natureza | Água |
| :--- | :--- | :--- | :--- | :--- |
| **1. Coleira de Espinhos** | +3 ATK. | +2 ATK. | +2 DEF. | +3 HP. |
| **2. Peitoral de Casca** | +5 DEF. | +2 ATK. | +2 DEF. | +3 HP. |
| **3. Botas de Correnteza** | +3 DEF. | +2 ATK. | +3 HP. | +2 DEF. |
| **4. Amuleto do Bigode** | +10 HP. | +2 ATK. | +2 DEF. | +4 HP. |
| **5. Óculos da Aura** | +4 ATK. | +2 ATK. | +3 HP. | +2 DEF. |

*O bônus elemental é acrescentado ao bônus base quando o personagem utiliza um equipamento compatível com seu elemento.*

### 🛡️ 2.3. Tabela de Classes

| Classe | Fogo | Natureza | Água |
| :--- | :--- | :--- | :--- |
| **1. Guardião** | +2 DEF. | +4 DEF. | +3 DEF. |
| **2. Duelista** | +4 ATK. | +3 ATK. | +4 ATK. |
| **3. Estrategista** | +4 HP. | +8 HP. | +6 HP. |

**Descrição das classes:**
- **Guardião:** especializado em resistência e proteção. Possui bastante vida e defesa, sendo ideal para suportar ataques.
- **Duelista:** especializado em causar dano. Possui ataques fortes e consegue pressionar o adversário.
- **Estrategista:** possui equilíbrio entre atributos e habilidades especiais. É especializado em recuperação e efeitos de suporte.

*Os bônus da tabela são adicionados aos atributos-base do personagem no início da batalha.*

### 🌟 2.4. Tabela de Passivas

| Passiva (Nome e Condição) | Fogo | Natureza | Água |
| :--- | :--- | :--- | :--- |
| **1. Instinto de Caça:** ativa quando o HP chega a 50% ou menos, uma vez por batalha. | Recebe +4 ATK por 2 turnos. | Recebe +3 DEF por 2 turnos. | Recupera 8 HP. |
| **2. Espírito de Matilha:** ativa após receber 2 ataques do adversário. | O próximo ataque básico causa 30% a mais de dano. | Recebe +4 DEF até seu próximo turno. | Recupera 6 HP. |
| **3. Casca Natural:** ativa automaticamente no início da batalha. | Recebe +2 ATK por 2 turnos. | Recebe +4 DEF por 2 turnos. | Recebe +3 DEF por 2 turnos. |
| **4. Fluxo Elemental:** ativa a cada 3 turnos. | O próximo ataque causa 20% a mais de dano. | Recupera 5 HP. | Recebe +3 DEF por 1 turno. |
| **5. Última Aura:** ativa uma vez por batalha quando o HP chega a 20% ou menos. | O próximo ataque causa 25% a mais de dano. | Recupera 12 HP. | Recebe +6 DEF por 2 turnos. |

---

## 🦸 3. Os 9 Personagens

### 🔹 Personagens do Fogo

#### Personagem #1

- **Nome e Título:** General Ronrom — O Comandante Miauista
- **Elemento:** Fogo.
- **Classe:** Guardião.
- **Facção:** Partido Miauista.
- **Espécie:** Gato Maine Coon.
- **Lore do Personagem:** General Ronrom é um dos principais líderes militares do Partido Miauista. Desde pequeno, demonstrou grande habilidade de liderança e domínio sobre as chamas. Após diversas vitórias contra os Capitauas, tornou-se o comandante responsável por proteger os territórios felinos. Seu maior sonho é transformar Auralândia em um império completamente dominado pelos gatos.
- **HP / ATK / DEF:** 150 / 18 / 22.
- **Passiva:** Casca Natural — começa a batalha com +2 ATK por 2 turnos.
- **Ataque Básico:** Patada Incandescente — desfere uma patada envolvida em chamas, causando dano equivalente a 100% do ATK.
- **Ataque Carregado:** Arranhão Solar — concentra energia nas garras e realiza um arranhão poderoso, causando 150% do ATK.
- **Habilidade Especial:** Muralha de Ronrom — cria uma barreira de fogo ao redor do corpo, recebendo +8 DEF por 2 turnos.
- **Prompt do Sprite (Gemini):** Crie um sprite de personagem para um RPG 2D em pixel art. Um gato Maine Coon laranja, grande e imponente, usando uma armadura vermelha e dourada de general, com uma pequena capa e uma expressão extremamente confiante. Possui chamas saindo das patas e um símbolo de bigode na armadura. Aparência de comandante felino. Corpo inteiro, pose de batalha, visual medieval fantástico, cores vibrantes, fundo transparente, sem textos, sem cenário, estilo pixel art consistente com um jogo de RPG.

#### Personagem #2

- **Nome e Título:** Rex Labareda — O Cão de Guerra
- **Elemento:** Fogo.
- **Classe:** Duelista.
- **Facção:** Capitaua.
- **Espécie:** Shiba Inu.
- **Lore do Personagem:** Rex Labareda é um dos guerreiros mais fanáticos do Capitaua. Conhecido por sua velocidade, agressividade e lealdade à matilha, ele cresceu ouvindo histórias sobre os conflitos entre cães e gatos. Desde então, jurou nunca perder uma batalha contra um Miauista. Seu maior objetivo é derrotar General Ronrom e conquistar o respeito de todo o Capitaua.
- **HP / ATK / DEF:** 115 / 24 / 12.
- **Passiva:** Espírito de Matilha — após receber 2 ataques, seu próximo ataque básico causa 30% a mais de dano.
- **Ataque Básico:** Mordida Fagulha — realiza uma mordida envolvida em pequenas chamas, causando dano equivalente a 100% do ATK.
- **Ataque Carregado:** Investida Vulcânica — corre em alta velocidade e atinge o adversário com uma investida explosiva, causando 160% do ATK.
- **Habilidade Especial:** Uivo das Brasas — realiza um uivo poderoso que desperta sua energia de batalha, recebendo +5 ATK por 2 turnos.
- **Prompt do Sprite (Gemini):** Crie um sprite de personagem para um RPG 2D em pixel art. Um cachorro Shiba Inu de pelagem laranja e branca, usando uma armadura de guerra vermelha e preta, com detalhes de fogo. Expressão determinada e competitiva, orelhas erguidas e postura agressiva de combate. Pequenas chamas aparecem ao redor das patas. Aparência de guerreiro canino de uma facção militar. Corpo inteiro, fundo transparente, sem textos, sem cenário, cores vibrantes e estilo pixel art de RPG.

#### Personagem #3

- **Nome e Título:** Fênix Pompom — A Maga das Nove Vidas
- **Elemento:** Fogo.
- **Classe:** Estrategista.
- **Facção:** Partido Miauista.
- **Espécie:** Gata Persa.
- **Lore do Personagem:** Fênix Pompom é uma gata persa conhecida por sua inteligência e domínio de magia elemental. Foi uma das primeiras criaturas a descobrir como controlar as chamas utilizando a própria aura. Apesar de sua aparência delicada e comportamento elegante, possui um poder destrutivo impressionante. É considerada uma das principais magas do Partido Miauista.
- **HP / ATK / DEF:** 120 / 21 / 14.
- **Passiva:** Última Aura — quando seu HP chega a 20% ou menos, seu próximo ataque causa 25% a mais de dano.
- **Ataque Básico:** Bola de Fogo — lança uma esfera flamejante contra o adversário, causando dano equivalente a 100% do ATK.
- **Ataque Carregado:** Chuva de Brasas — invoca diversas pequenas bolas de fogo que atingem o adversário, causando 140% do ATK.
- **Habilidade Especial:** Renascimento Flamejante — utiliza sua aura para recuperar 18 HP.
- **Prompt do Sprite (Gemini):** Crie um sprite de personagem para um RPG 2D em pixel art. Uma gata persa branca, com pelos volumosos e aparência elegante, usando um manto vermelho e dourado de maga. Possui olhos brilhantes e uma pequena coroa dourada. Uma chama mágica flutua acima de sua pata, enquanto partículas de fogo envolvem seu corpo. Aparência de feiticeira felina poderosa e sofisticada. Corpo inteiro, fundo transparente, sem textos, sem cenário, estilo pixel art de RPG.

---

### 🔹 Personagens da Natureza

#### Personagem #4

- **Nome e Título:** Jurema Folhaverde — A Guardiã da Floresta
- **Elemento:** Natureza.
- **Classe:** Guardião.
- **Facção:** Aliada do Partido Miauista.
- **Espécie:** Capivara.
- **Lore do Personagem:** Jurema sempre viveu tranquilamente nas florestas de Auralândia. Porém, quando os conflitos entre os partidos começaram a atingir as regiões naturais, sua casa foi ameaçada. Cansada de ver a natureza sendo prejudicada pelas batalhas, decidiu lutar para proteger seu território. Apesar de não gostar de conflitos, é extremamente forte e não permite que ninguém ameace sua floresta.
- **HP / ATK / DEF:** 145 / 17 / 21.
- **Passiva:** Casca Natural — começa a batalha recebendo +4 DEF por 2 turnos.
- **Ataque Básico:** Patada de Cipó — utiliza cipós para fortalecer sua patada, causando dano equivalente a 100% do ATK.
- **Ataque Carregado:** Raízes Esmagadoras — faz raízes surgirem do chão e atingirem o adversário, causando 140% do ATK.
- **Habilidade Especial:** Floresta Protetora — invoca uma barreira de folhas e raízes, recebendo +6 DEF e recuperando 5 HP.
- **Prompt do Sprite (Gemini):** Crie um sprite de personagem para um RPG 2D em pixel art. Uma capivara marrom de aparência tranquila e imponente, usando uma armadura feita de folhas, cipós e pequenas flores. Possui uma pequena coroa de galhos e uma expressão serena, porém determinada. Raízes e folhas mágicas aparecem ao redor de suas patas. Aparência de guardiã da natureza. Corpo inteiro, fundo transparente, sem textos, sem cenário, cores naturais e estilo pixel art de RPG.

#### Personagem #5

- **Nome e Título:** Lobo Musgo — O Predador Verde
- **Elemento:** Natureza.
- **Classe:** Duelista.
- **Facção:** Capitaua.
- **Espécie:** Lobo.
- **Lore do Personagem:** Lobo Musgo nasceu nas regiões mais selvagens de Auralândia e aprendeu desde cedo a sobreviver sozinho. Com o passar do tempo, desenvolveu uma conexão especial com a natureza, conseguindo controlar plantas e espinhos. Ao conhecer os integrantes do Capitaua, encontrou uma matilha com os mesmos objetivos de força e domínio. Hoje, é um dos combatentes mais perigosos do grupo.
- **HP / ATK / DEF:** 125 / 23 / 15.
- **Passiva:** Instinto de Caça — quando seu HP chega a 50% ou menos, recebe +3 DEF por 2 turnos.
- **Ataque Básico:** Mordida Selvagem — realiza uma mordida rápida e poderosa, causando dano equivalente a 100% do ATK.
- **Ataque Carregado:** Investida Espinhosa — avança envolvido por espinhos naturais, causando 160% do ATK.
- **Habilidade Especial:** Fúria da Floresta — desperta sua conexão com a natureza, recebendo +5 ATK por 2 turnos.
- **Prompt do Sprite (Gemini):** Crie um sprite de personagem para um RPG 2D em pixel art. Um lobo cinza de aparência selvagem, com pelos escuros e detalhes verdes de musgo e folhas. Usa uma armadura leve de couro e cipós, com espinhos naturais nos ombros e nas patas. Olhar feroz e postura de combate. Aparência de predador da floresta. Corpo inteiro, fundo transparente, sem textos, sem cenário, cores verdes e cinzas, estilo pixel art de RPG.

#### Personagem #6

- **Nome e Título:** Tito Trepadeira — O Pequeno Druida
- **Elemento:** Natureza.
- **Classe:** Estrategista.
- **Facção:** Independente, simpatizante do Partido Miauista.
- **Espécie:** Esquilo.
- **Lore do Personagem:** Tito é um pequeno esquilo que passou a vida estudando as plantas e os segredos das florestas. Apesar de seu tamanho, possui um conhecimento impressionante sobre magia natural. Ele não gosta de se envolver em guerras, mas decidiu entrar no Coliseu do Ronrom para impedir que os conflitos destruam os lugares que tanto protege. É conhecido por sua inteligência e por irritar seus adversários com estratégias inesperadas.
- **HP / ATK / DEF:** 110 / 19 / 13.
- **Passiva:** Fluxo Elemental — a cada 3 turnos, recupera 5 HP.
- **Ataque Básico:** Semente Veloz — dispara uma semente endurecida contra o adversário, causando 90% do ATK.
- **Ataque Carregado:** Chuva de Espinhos — lança diversas sementes espinhosas, causando 140% do ATK.
- **Habilidade Especial:** Jardim Encantado — invoca plantas mágicas que recuperam 12 HP e concedem +3 DEF por 1 turno.
- **Prompt do Sprite (Gemini):** Crie um sprite de personagem para um RPG 2D em pixel art. Um pequeno esquilo marrom e fofo, com uma cauda grande e volumosa, usando uma capa verde feita de folhas e um pequeno chapéu de druida. Carrega um cajado de madeira com uma pequena planta brilhante na ponta. Possui expressão esperta e postura confiante. Pequenas folhas mágicas flutuam ao redor. Corpo inteiro, fundo transparente, sem textos, sem cenário, estilo pixel art de RPG.

---

### 🔹 Personagens da Água

#### Personagem #7

- **Nome e Título:** Nami Maré Mansa — A Feiticeira dos Oceanos
- **Elemento:** Água.
- **Classe:** Estrategista.
- **Facção:** Partido Miauista.
- **Espécie:** Gata branca.
- **Lore do Personagem:** Nami é uma gata que nasceu próxima às regiões costeiras de Auralândia. Desde pequena, demonstrou uma conexão especial com a água, conseguindo controlar pequenas ondas apenas com sua aura. Com o passar dos anos, tornou-se uma das maiores feiticeiras aquáticas do mundo. Sua inteligência e capacidade estratégica fizeram dela uma importante integrante do Partido Miauista.
- **HP / ATK / DEF:** 125 / 18 / 17.
- **Passiva:** Fluxo Elemental — a cada 3 turnos, recebe +3 DEF por 1 turno.
- **Ataque Básico:** Jato Aquático — dispara um jato de água concentrado, causando dano equivalente a 100% do ATK.
- **Ataque Carregado:** Onda Cortante — cria uma lâmina de água que atinge o adversário, causando 150% do ATK.
- **Habilidade Especial:** Maré Restauradora — utiliza as correntes aquáticas para recuperar 14 HP e remover um efeito negativo.
- **Prompt do Sprite (Gemini):** Crie um sprite de personagem para um RPG 2D em pixel art. Uma gata branca elegante, com olhos azuis e um manto azul-claro decorado com ondas e pequenas pérolas. Possui uma tiara prateada e segura uma esfera mágica de água entre as patas. Pequenas gotas e ondas flutuam ao redor de seu corpo. Aparência de maga aquática sofisticada. Corpo inteiro, fundo transparente, sem textos, sem cenário, estilo pixel art de RPG.

#### Personagem #8

- **Nome e Título:** Capitão Auquático — O Almirante do Capitaua
- **Elemento:** Água.
- **Classe:** Guardião.
- **Facção:** Capitaua.
- **Espécie:** Golden Retriever.
- **Lore do Personagem:** Capitão Auquático é um dos líderes mais respeitados do Capitaua. Responsável por comandar as regiões costeiras e proteger os territórios caninos próximos ao oceano, tornou-se conhecido por sua resistência e lealdade. Apesar de sua aparência amigável, não demonstra piedade durante as competições. Sua maior missão é garantir a vitória do Capitaua no Coliseu do Ronrom.
- **HP / ATK / DEF:** 150 / 17 / 22.
- **Passiva:** Espírito de Matilha — após receber 2 ataques, recupera 6 HP.
- **Ataque Básico:** Patada de Maré — atinge o adversário com uma patada envolvida em água, causando 100% do ATK.
- **Ataque Carregado:** Canhão de Água — concentra uma grande quantidade de água e dispara um jato poderoso, causando 145% do ATK.
- **Habilidade Especial:** Barreira Oceânica — cria uma barreira de água que concede +8 DEF por 2 turnos.
- **Prompt do Sprite (Gemini):** Crie um sprite de personagem para um RPG 2D em pixel art. Um Golden Retriever de pelagem dourada, usando uma armadura azul-marinho e prateada de almirante, com detalhes que lembram ondas do oceano. Usa um pequeno chapéu militar e carrega um tridente azul. Expressão confiante e postura de comandante. Água mágica envolve suas patas. Corpo inteiro, fundo transparente, sem textos, sem cenário, estilo pixel art de RPG.

#### Personagem #9

- **Nome e Título:** Lola Lontrinha — A Ladra das Correntes
- **Elemento:** Água.
- **Classe:** Duelista.
- **Facção:** Independente.
- **Espécie:** Lontra.
- **Lore do Personagem:** Lola é uma lontra extremamente esperta e oportunista, que nunca demonstrou interesse em apoiar os Miauistas ou os Capitauas. Seu objetivo é ganhar fama, acumular tesouros e provar que pode derrotar qualquer adversário. Conhecida por sua velocidade e agilidade, utiliza a água ao seu redor para confundir os inimigos e realizar ataques inesperados. Entrou no torneio apenas pela recompensa e pela diversão de competir.
- **HP / ATK / DEF:** 115 / 23 / 12.
- **Passiva:** Instinto de Caça — quando seu HP chega a 50% ou menos, recupera 8 HP.
- **Ataque Básico:** Chicote de Água — cria um chicote aquático e atinge o adversário, causando 110% do ATK.
- **Ataque Carregado:** Redemoinho Veloz — gira rapidamente e cria um redemoinho que atinge o adversário, causando 160% do ATK.
- **Habilidade Especial:** Deslize Aquático — utiliza a água para ganhar velocidade, recebendo +5 ATK por 2 turnos.
- **Prompt do Sprite (Gemini):** Crie um sprite de personagem para um RPG 2D em pixel art. Uma lontra marrom pequena e ágil, usando uma bandana azul, uma roupa leve de aventureira e uma pequena bolsa de tesouros presa à cintura. Segura uma adaga ornamental feita de água cristalizada. Possui expressão travessa e postura descontraída de combate. Pequenas gotas e redemoinhos aparecem ao redor de seu corpo. Corpo inteiro, fundo transparente, sem textos, sem cenário, estilo pixel art de RPG.

---

## 📋 4. Quadro-Resumo dos 9 Personagens

| # | Nome do Personagem | Elemento | Classe | HP | ATK | DEF | Passiva | Ataque Básico | Ataque Carregado | Habilidade |
| :-: | :--- | :--- | :--- | :-: | :-: | :-: | :--- | :--- | :--- | :--- |
| **1** | General Ronrom | Fogo | Guardião | 150 | 18 | 22 | Casca Natural | Patada Incandescente | Arranhão Solar | Muralha de Ronrom |
| **2** | Rex Labareda | Fogo | Duelista | 115 | 24 | 12 | Espírito de Matilha | Mordida Fagulha | Investida Vulcânica | Uivo das Brasas |
| **3** | Fênix Pompom | Fogo | Estrategista | 120 | 21 | 14 | Última Aura | Bola de Fogo | Chuva de Brasas | Renascimento Flamejante |
| **4** | Jurema Folhaverde | Natureza | Guardião | 145 | 17 | 21 | Casca Natural | Patada de Cipó | Raízes Esmagadoras | Floresta Protetora |
| **5** | Lobo Musgo | Natureza | Duelista | 125 | 23 | 15 | Instinto de Caça | Mordida Selvagem | Investida Espinhosa | Fúria da Floresta |
| **6** | Tito Trepadeira | Natureza | Estrategista | 110 | 19 | 13 | Fluxo Elemental | Semente Veloz | Chuva de Espinhos | Jardim Encantado |
| **7** | Nami Maré Mansa | Água | Estrategista | 125 | 18 | 17 | Fluxo Elemental | Jato Aquático | Onda Cortante | Maré Restauradora |
| **8** | Capitão Auquático | Água | Guardião | 150 | 17 | 22 | Espírito de Matilha | Patada de Maré | Canhão de Água | Barreira Oceânica |
| **9** | Lola Lontrinha | Água | Duelista | 115 | 23 | 12 | Instinto de Caça | Chicote de Água | Redemoinho Veloz | Deslize Aquático |

---

## 🏆 5. Rivalidades e Desfecho do Torneio

- **Principais Rivalidades entre os Personagens:**

1. **General Ronrom vs. Rex Labareda:** representam os líderes e símbolos de seus respectivos partidos. A rivalidade entre os dois começou após diversas derrotas e provocações entre os Miauistas e os Capitauas. Ambos desejam provar que sua facção é superior.

2. **Jurema Folhaverde vs. Lobo Musgo:** possuem visões completamente diferentes sobre a natureza. Jurema deseja proteger as florestas, enquanto Lobo Musgo acredita que a força é o único caminho para dominar esses territórios.

3. **Fênix Pompom vs. Capitão Auquático:** disputam o título de maior especialista elemental da arena. Fênix acredita que o fogo é o elemento mais poderoso, enquanto Capitão Auquático defende que a água sempre encontra uma maneira de vencer.

4. **Nami Maré Mansa vs. Lola Lontrinha:** apesar de utilizarem o mesmo elemento, possuem estilos completamente diferentes. Nami utiliza estratégia e controle, enquanto Lola prefere velocidade e ataques inesperados.

5. **Tito Trepadeira vs. Rex Labareda:** Tito costuma provocar Rex durante as batalhas, utilizando sua inteligência para escapar das investidas do cachorro. Rex não suporta ser enganado por um esquilo tão pequeno.

- **Epílogo / O que acontece com o grande campeão da Arena:**

Depois de enfrentar todos os adversários e superar os maiores desafios do Coliseu do Ronrom, o último combatente restante recebe o título de **Supremo Farmador de Aura**.

O vencedor ganha uma enorme quantidade de reconhecimento e recebe a lendária Coroa da Aura, um artefato que concede ao seu portador o direito de decidir o futuro de Auralândia.

O desfecho depende da facção do campeão:

- **Final Miauista:** caso um integrante do Partido Miauista vença, os felinos conquistam o controle de Auralândia. General Ronrom assume o comando do novo império, prometendo uma era de luxo, conforto e supremacia felina.
- **Final Capitaua:** caso um integrante do Capitaua vença, os cães assumem o domínio do mundo. Rex Labareda ou Capitão Auquático lidera a nova era canina, estabelecendo a força e a união da matilha como principais valores.
- **Final Independente:** caso Tito ou Lola vença, os dois grandes partidos perdem sua influência sobre o mundo. O campeão propõe uma nova organização para Auralândia, na qual nenhuma espécie ou facção possui domínio absoluto.

Assim, o destino de Auralândia fica nas patas do grande campeão!

**FIM... OU SERÁ QUE É APENAS O COMEÇO DE UMA NOVA GUERRA?**