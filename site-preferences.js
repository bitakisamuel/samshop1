(() => {
    const languages = { sw: 0, fr: 1, zh: 2, ar: 3 };
    const translations = {
        "Home": ["Nyumbani", "Accueil", "首页", "الرئيسية"],
        "Store": ["Duka", "Boutique", "商店", "المتجر"],
        "Products": ["Bidhaa", "Produits", "商品", "المنتجات"],
        "Cart": ["Kikapu", "Panier", "购物车", "السلة"],
        "Cart (": ["Kikapu (", "Panier (", "购物车 (", "السلة ("],
        "Contact Us": ["Wasiliana nasi", "Contactez-nous", "联系我们", "اتصل بنا"],
        "Login": ["Ingia", "Connexion", "登录", "تسجيل الدخول"],
        "Logout": ["Toka", "Déconnexion", "退出登录", "تسجيل الخروج"],
        "Language": ["Lugha", "Langue", "语言", "اللغة"],
        "Chat on WhatsApp": ["Piga gumzo kwenye WhatsApp", "Discuter sur WhatsApp", "通过 WhatsApp 聊天", "الدردشة عبر واتساب"],
        "© 2026 SamShop. All rights reserved.": ["© 2026 SamShop. Haki zote zimehifadhiwa.", "© 2026 SamShop. Tous droits réservés.", "© 2026 SamShop。保留所有权利。", "© 2026 SamShop. جميع الحقوق محفوظة."],
        "Welcome to SamShop": ["Karibu SamShop", "Bienvenue chez SamShop", "欢迎来到 SamShop", "مرحبًا بك في SamShop"],
        "Your simple online shopping destination.": ["Duka lako rahisi la mtandaoni.", "Votre boutique en ligne, tout simplement.", "您的便捷网上购物平台。", "وجهتك البسيطة للتسوق عبر الإنترنت."],
        "Explore Products": ["Angalia bidhaa", "Découvrir les produits", "浏览商品", "تصفح المنتجات"],
        "Ready to order?": ["Tayari kuagiza?", "Prêt à commander ?", "准备下单了吗？", "هل أنت مستعد للطلب؟"],
        "Call or WhatsApp us on": ["Tupigie simu au WhatsApp kwa", "Appelez-nous ou écrivez-nous sur WhatsApp au", "请致电或通过 WhatsApp 联系我们：", "اتصل بنا أو راسلنا عبر واتساب على"],
        "Call or WhatsApp": ["Piga simu au WhatsApp", "Appelez-nous ou écrivez-nous sur WhatsApp", "致电或通过 WhatsApp 联系", "اتصل أو راسلنا عبر واتساب"],
        "Pay directly by M-Pesa to": ["Lipa moja kwa moja kwa M-Pesa kwa", "Payez directement par M-Pesa au", "直接通过 M-Pesa 付款至", "ادفع مباشرة عبر إم-بيسا إلى"],
        "or place your order online.": ["au agiza mtandaoni.", "ou commandez en ligne.", "或在线下单。", "أو أرسل طلبك عبر الإنترنت."],
        "Order on WhatsApp": ["Agiza kupitia WhatsApp", "Commander sur WhatsApp", "通过 WhatsApp 下单", "اطلب عبر واتساب"],
        "Why Shop With Us?": ["Kwa nini ununue kwetu?", "Pourquoi acheter chez nous ?", "为什么选择我们？", "لماذا تتسوق لدينا؟"],
        "Discover quality products at affordable prices.": ["Pata bidhaa bora kwa bei nafuu.", "Découvrez des produits de qualité à prix abordables.", "发现优质且价格实惠的商品。", "اكتشف منتجات عالية الجودة بأسعار مناسبة."],
        "Our Products": ["Bidhaa zetu", "Nos produits", "我们的商品", "منتجاتنا"],
        "Search products": ["Tafuta bidhaa", "Rechercher des produits", "搜索商品", "ابحث عن المنتجات"],
        "Search": ["Tafuta", "Rechercher", "搜索", "بحث"],
        "No products found.": ["Hakuna bidhaa zilizopatikana.", "Aucun produit trouvé.", "未找到商品。", "لم يتم العثور على منتجات."],
        "View Details": ["Tazama maelezo", "Voir les détails", "查看详情", "عرض التفاصيل"],
        "Add to Cart": ["Ongeza kwenye kikapu", "Ajouter au panier", "加入购物车", "أضف إلى السلة"],
        "SamShop Collection": ["Bidhaa za SamShop", "Collection SamShop", "SamShop 商品", "مجموعة SamShop"],
        "Quantity": ["Idadi", "Quantité", "数量", "الكمية"],
        "Need help ordering?": ["Unahitaji msaada wa kuagiza?", "Besoin d'aide pour commander ?", "需要帮助下单吗？", "هل تحتاج إلى مساعدة في الطلب؟"],
        "Order this product on WhatsApp": ["Agiza bidhaa hii kupitia WhatsApp", "Commander ce produit sur WhatsApp", "通过 WhatsApp 订购此商品", "اطلب هذا المنتج عبر واتساب"],
        "Continue Shopping": ["Endelea kununua", "Continuer vos achats", "继续购物", "متابعة التسوق"],
        "← Continue Shopping": ["← Endelea kununua", "← Continuer vos achats", "← 继续购物", "← متابعة التسوق"],
        "Product not found": ["Bidhaa haikupatikana", "Produit introuvable", "未找到商品", "المنتج غير موجود"],
        "Back to Products": ["Rudi kwenye bidhaa", "Retour aux produits", "返回商品", "العودة إلى المنتجات"],
        "Shopping Cart": ["Kikapu cha ununuzi", "Panier", "购物车", "سلة التسوق"],
        "Your cart is empty": ["Kikapu chako ni tupu", "Votre panier est vide", "购物车为空", "سلتك فارغة"],
        "Browse our products and add something you like.": ["Angalia bidhaa zetu na uongeze unayopenda.", "Parcourez nos produits et ajoutez ceux qui vous plaisent.", "浏览商品并添加您喜欢的商品。", "تصفح منتجاتنا وأضف ما يعجبك."],
        "Qty": ["Idadi", "Qté", "数量", "الكمية"],
        "Remove": ["Ondoa", "Retirer", "移除", "إزالة"],
        "Update Cart": ["Sasisha kikapu", "Mettre à jour le panier", "更新购物车", "تحديث السلة"],
        "Order Summary": ["Muhtasari wa agizo", "Récapitulatif de la commande", "订单摘要", "ملخص الطلب"],
        "Subtotal": ["Jumla ndogo", "Sous-total", "小计", "المجموع الفرعي"],
        "Total": ["Jumla", "Total", "总计", "الإجمالي"],
        "Proceed to Checkout": ["Endelea kulipa", "Passer à la caisse", "前往结账", "المتابعة إلى الدفع"],
        "Secure checkout": ["Malipo salama", "Paiement sécurisé", "安全结账", "دفع آمن"],
        "Complete your order": ["Kamilisha agizo lako", "Finalisez votre commande", "完成订单", "أكمل طلبك"],
        "Delivery information": ["Taarifa za uwasilishaji", "Informations de livraison", "配送信息", "معلومات التوصيل"],
        "Full name": ["Jina kamili", "Nom complet", "姓名", "الاسم الكامل"],
        "Email address": ["Anwani ya barua pepe", "Adresse e-mail", "电子邮箱", "البريد الإلكتروني"],
        "Phone number": ["Nambari ya simu", "Numéro de téléphone", "电话号码", "رقم الهاتف"],
        "Delivery address": ["Anwani ya uwasilishaji", "Adresse de livraison", "配送地址", "عنوان التوصيل"],
        "Payment method": ["Njia ya malipo", "Mode de paiement", "付款方式", "طريقة الدفع"],
        "M-Pesa · STK Push": ["M-Pesa · Ombi la STK", "M-Pesa · Demande STK", "M-Pesa · STK 推送", "إم-بيسا · طلب STK"],
        "For direct M-Pesa payment, send to": ["Kwa malipo ya moja kwa moja ya M-Pesa, tuma kwa", "Pour un paiement M-Pesa direct, envoyez au", "如需直接使用 M-Pesa 付款，请发送至", "للدفع المباشر عبر إم-بيسا، أرسل إلى"],
        "and call us to confirm. Online checkout sends an STK prompt to the phone number above.": ["kisha utupigie kuthibitisha. Malipo ya mtandaoni yatatuma ombi la STK kwa nambari ya simu hapo juu.", "et appelez-nous pour confirmer. Le paiement en ligne envoie une demande STK au numéro ci-dessus.", "并致电确认。在线结账会向上方的电话号码发送 STK 提示。", "واتصل بنا للتأكيد. يرسل الدفع عبر الإنترنت طلب STK إلى رقم الهاتف أعلاه."],
        "Cash on Delivery": ["Lipa ukiletewa", "Paiement à la livraison", "货到付款", "الدفع عند الاستلام"],
        "Place order": ["Weka agizo", "Passer la commande", "提交订单", "تأكيد الطلب"],
        "M-Pesa payments are securely prompted on your phone. Never share your PIN.": ["Malipo ya M-Pesa yataombwa kwa usalama kwenye simu yako. Usishiriki PIN yako.", "Le paiement M-Pesa est demandé en toute sécurité sur votre téléphone. Ne partagez jamais votre code PIN.", "M-Pesa 会在您的手机上安全发起付款提示。请勿分享 PIN 码。", "يتم طلب الدفع عبر إم-بيسا بأمان على هاتفك. لا تشارك رقم PIN."],
        "Approve the M-Pesa prompt": ["Kubali ombi la M-Pesa", "Validez la demande M-Pesa", "请批准 M-Pesa 付款提示", "وافق على طلب إم-بيسا"],
        "Check your phone and enter your M-Pesa PIN to pay KSh": ["Angalia simu yako na uweke PIN ya M-Pesa kulipa KSh", "Consultez votre téléphone et saisissez votre code PIN M-Pesa pour payer KSh", "请查看手机并输入 M-Pesa PIN 以支付 KSh", "تحقق من هاتفك وأدخل رقم PIN الخاص بإم-بيسا لدفع KSh"],
        "Payment status:": ["Hali ya malipo:", "État du paiement :", "付款状态：", "حالة الدفع:"],
        "Awaiting payment": ["Inasubiri malipo", "En attente du paiement", "等待付款", "بانتظار الدفع"],
        "Payment was not completed": ["Malipo hayakukamilika", "Le paiement n'a pas été effectué", "付款未完成", "لم تكتمل عملية الدفع"],
        "Your order is saved, but payment did not go through. You can try the M-Pesa prompt again.": ["Agizo lako limehifadhiwa lakini malipo hayakukamilika. Unaweza kujaribu ombi la M-Pesa tena.", "Votre commande est enregistrée, mais le paiement a échoué. Vous pouvez réessayer la demande M-Pesa.", "订单已保存，但付款未成功。您可以再次尝试 M-Pesa 付款。", "تم حفظ طلبك لكن الدفع لم يكتمل. يمكنك إعادة محاولة طلب إم-بيسا."],
        "Retry M-Pesa payment": ["Jaribu tena malipo ya M-Pesa", "Réessayer le paiement M-Pesa", "重试 M-Pesa 付款", "إعادة محاولة الدفع عبر إم-بيسا"],
        "Order received": ["Agizo limepokelewa", "Commande reçue", "已收到订单", "تم استلام الطلب"],
        "Thank you,": ["Asante,", "Merci,", "感谢您，", "شكرًا لك،"],
        "We’ll process your order and contact you about delivery.": ["Tutashughulikia agizo lako na tutawasiliana nawe kuhusu uwasilishaji.", "Nous traiterons votre commande et vous contacterons pour la livraison.", "我们会处理您的订单并联系您安排配送。", "سنقوم بمعالجة طلبك والتواصل معك بشأن التوصيل."],
        "Payment:": ["Malipo:", "Paiement :", "付款：", "الدفع:"],
        "M-Pesa receipt:": ["Risiti ya M-Pesa:", "Reçu M-Pesa :", "M-Pesa 收据：", "إيصال إم-بيسا:"],
        "Print receipt": ["Chapisha risiti", "Imprimer le reçu", "打印收据", "طباعة الإيصال"],
        "SamShop Payment Receipt": ["Risiti ya Malipo ya SamShop", "Reçu de paiement SamShop", "SamShop 付款收据", "إيصال دفع SamShop"],
        "Receipt number": ["Nambari ya risiti", "Numéro du reçu", "收据编号", "رقم الإيصال"],
        "Order number": ["Nambari ya agizo", "Numéro de commande", "订单编号", "رقم الطلب"],
        "Customer": ["Mteja", "Client", "客户", "العميل"],
        "Phone": ["Simu", "Téléphone", "电话", "الهاتف"],
        "Item": ["Bidhaa", "Article", "商品", "المنتج"],
        "Price": ["Bei", "Prix", "价格", "السعر"],
        "SamShop Support": ["Usaidizi wa SamShop", "Assistance SamShop", "SamShop 客服", "دعم SamShop"],
        "Questions about an order, product or seller account? Send us a message.": ["Una swali kuhusu agizo, bidhaa au akaunti ya muuzaji? Tutumie ujumbe.", "Une question sur une commande, un produit ou un compte vendeur ? Écrivez-nous.", "对订单、商品或卖家账户有疑问？请给我们留言。", "هل لديك سؤال حول طلب أو منتج أو حساب بائع؟ أرسل لنا رسالة."],
        "Email": ["Barua pepe", "E-mail", "电子邮箱", "البريد الإلكتروني"],
        "Phone / WhatsApp": ["Simu / WhatsApp", "Téléphone / WhatsApp", "电话 / WhatsApp", "الهاتف / واتساب"],
        "Direct M-Pesa payment": ["Malipo ya moja kwa moja ya M-Pesa", "Paiement M-Pesa direct", "直接 M-Pesa 付款", "الدفع المباشر عبر إم-بيسا"],
        "Send payment to": ["Tuma malipo kwa", "Envoyez le paiement à", "请将款项发送至", "أرسل الدفع إلى"],
        "WhatsApp": ["WhatsApp", "WhatsApp", "WhatsApp", "واتساب"],
        "Instagram": ["Instagram", "Instagram", "Instagram", "إنستغرام"],
        "Facebook": ["Facebook", "Facebook", "Facebook", "فيسبوك"],
        "Full Name": ["Jina kamili", "Nom complet", "姓名", "الاسم الكامل"],
        "Subject": ["Mada", "Sujet", "主题", "الموضوع"],
        "Message": ["Ujumbe", "Message", "留言", "الرسالة"],
        "Send Message": ["Tuma ujumbe", "Envoyer le message", "发送留言", "إرسال الرسالة"],
        "Thank you. Your message has been sent.": ["Asante. Ujumbe wako umetumwa.", "Merci. Votre message a été envoyé.", "谢谢，您的留言已发送。", "شكرًا لك. تم إرسال رسالتك."],
        "Print message confirmation": ["Chapisha uthibitisho wa ujumbe", "Imprimer la confirmation du message", "打印留言确认", "طباعة تأكيد الرسالة"],
        "Message confirmation": ["Uthibitisho wa ujumbe", "Confirmation du message", "留言确认", "تأكيد الرسالة"],
        "Message reference": ["Nambari ya kumbukumbu ya ujumbe", "Référence du message", "留言编号", "مرجع الرسالة"],
        "Submitted": ["Imetumwa", "Envoyé", "已提交", "تم الإرسال"],
        "Create Customer Account": ["Fungua akaunti ya mteja", "Créer un compte client", "创建客户账户", "إنشاء حساب عميل"],
        "Password": ["Nenosiri", "Mot de passe", "密码", "كلمة المرور"],
        "Confirm Password": ["Thibitisha nenosiri", "Confirmer le mot de passe", "确认密码", "تأكيد كلمة المرور"],
        "Create Account": ["Fungua akaunti", "Créer un compte", "创建账户", "إنشاء حساب"],
        "Already registered?": ["Umesajiliwa tayari?", "Déjà inscrit ?", "已经注册？", "هل سجلت من قبل؟"],
        "New customer?": ["Mteja mpya?", "Nouveau client ?", "新客户？", "عميل جديد؟"],
        "Create an account": ["Fungua akaunti", "Créer un compte", "创建账户", "إنشاء حساب"],
        "Invalid email or password.": ["Barua pepe au nenosiri si sahihi.", "E-mail ou mot de passe incorrect.", "邮箱或密码错误。", "البريد الإلكتروني أو كلمة المرور غير صحيحة."],
        "First login from this computer will set up the administrator account with the email above and the password you enter.": ["Kuingia kwa mara ya kwanza kutoka kwenye kompyuta hii kutasanidi akaunti ya msimamizi kwa barua pepe iliyo juu na nenosiri utakaloingiza.", "La première connexion depuis cet ordinateur configurera le compte administrateur avec l'adresse ci-dessus et le mot de passe saisi.", "首次从此电脑登录时，将使用上方邮箱和您输入的密码设置管理员账户。", "سيؤدي تسجيل الدخول لأول مرة من هذا الكمبيوتر إلى إعداد حساب المسؤول بالبريد الإلكتروني أعلاه وكلمة المرور التي تدخلها."],
        "My Account": ["Akaunti yangu", "Mon compte", "我的账户", "حسابي"],
        "Welcome,": ["Karibu,", "Bienvenue,", "欢迎，", "مرحبًا،"],
        "Account Role": ["Jukumu la akaunti", "Rôle du compte", "账户角色", "دور الحساب"],
        "Cart Items": ["Bidhaa kwenye kikapu", "Articles du panier", "购物车商品", "عناصر السلة"],
        "Recent orders": ["Maagizo ya hivi karibuni", "Commandes récentes", "近期订单", "الطلبات الأخيرة"],
        "You haven’t placed an order yet.": ["Bado hujaweka agizo.", "Vous n'avez pas encore passé de commande.", "您还没有下过订单。", "لم تقم بأي طلب بعد."],
        "Browse the store": ["Angalia duka", "Parcourir la boutique", "浏览商店", "تصفح المتجر"],
        "Order": ["Agizo", "Commande", "订单", "الطلب"],
        "Date": ["Tarehe", "Date", "日期", "التاريخ"],
        "Payment": ["Malipo", "Paiement", "付款", "الدفع"],
        "Status": ["Hali", "Statut", "状态", "الحالة"],
        "Customer Actions": ["Vitendo vya mteja", "Actions client", "客户操作", "إجراءات العميل"],
        "Browse Products": ["Angalia bidhaa", "Parcourir les produits", "浏览商品", "تصفح المنتجات"],
        "View Cart": ["Tazama kikapu", "Voir le panier", "查看购物车", "عرض السلة"],
        "Checkout": ["Malipo", "Paiement", "结账", "الدفع"],
        "Seller Dashboard": ["Dashibodi ya muuzaji", "Tableau de bord vendeur", "卖家面板", "لوحة البائع"],
        "Seller Workspace": ["Eneo la kazi la muuzaji", "Espace vendeur", "卖家工作区", "مساحة عمل البائع"],
        "Available Products": ["Bidhaa zinazopatikana", "Produits disponibles", "可用商品", "المنتجات المتاحة"],
        "Role": ["Jukumu", "Rôle", "角色", "الدور"],
        "Catalog Access": ["Ufikiaji wa katalogi", "Accès au catalogue", "商品目录访问", "الوصول إلى الكتالوج"],
        "As a seller, you can browse products and manage customer-facing sales activity. Only administrators can add or remove store products.": ["Kama muuzaji, unaweza kutazama bidhaa na kusimamia mauzo. Wasimamizi pekee wanaweza kuongeza au kuondoa bidhaa.", "En tant que vendeur, vous pouvez parcourir les produits et gérer les ventes. Seuls les administrateurs peuvent ajouter ou supprimer des produits.", "作为卖家，您可以浏览商品并管理销售。只有管理员可以添加或删除商店商品。", "بصفتك بائعًا، يمكنك تصفح المنتجات وإدارة المبيعات. يمكن للمسؤولين فقط إضافة منتجات المتجر أو إزالتها."],
        "View products": ["Tazama bidhaa", "Voir les produits", "查看商品", "عرض المنتجات"],
        "View seller dashboard": ["Tazama dashibodi ya muuzaji", "Voir le tableau de bord vendeur", "查看卖家面板", "عرض لوحة البائع"],
        "Add products (Admin only)": ["Ongeza bidhaa (msimamizi pekee)", "Ajouter des produits (administrateur uniquement)", "添加商品（仅管理员）", "إضافة المنتجات (للمسؤول فقط)"],
        "Product": ["Bidhaa", "Produit", "商品", "المنتج"],
        "Listed": ["Imeorodheshwa", "En ligne", "已上架", "مدرج"],
        "Administration": ["Usimamizi", "Administration", "管理", "الإدارة"],
        "Administrator Dashboard": ["Dashibodi ya msimamizi", "Tableau de bord administrateur", "管理员面板", "لوحة المسؤول"],
        "Users": ["Watumiaji", "Utilisateurs", "用户", "المستخدمون"],
        "Orders": ["Maagizo", "Commandes", "订单", "الطلبات"],
        "Messages": ["Ujumbe", "Messages", "留言", "الرسائل"],
        "Manage Products": ["Simamia bidhaa", "Gérer les produits", "管理商品", "إدارة المنتجات"],
        "Manage products": ["Simamia bidhaa", "Gérer les produits", "管理商品", "إدارة المنتجات"],
        "Recent Contact Messages": ["Ujumbe wa hivi karibuni", "Messages récents", "近期留言", "الرسائل الأخيرة"],
        "User Roles and Permissions": ["Majukumu na ruhusa za watumiaji", "Rôles et autorisations", "用户角色和权限", "أدوار المستخدمين والأذونات"],
        "Administrator": ["Msimamizi", "Administrateur", "管理员", "المسؤول"],
        "Seller": ["Muuzaji", "Vendeur", "卖家", "البائع"],
        "Customer": ["Mteja", "Client", "客户", "العميل"],
        "Current account": ["Akaunti ya sasa", "Compte actuel", "当前账户", "الحساب الحالي"],
        "Save": ["Hifadhi", "Enregistrer", "保存", "حفظ"],
        "Save Changes": ["Hifadhi mabadiliko", "Enregistrer les modifications", "保存更改", "حفظ التغييرات"],
        "Add Product": ["Ongeza bidhaa", "Ajouter un produit", "添加商品", "إضافة منتج"],
        "Edit Product": ["Hariri bidhaa", "Modifier le produit", "编辑商品", "تعديل المنتج"],
        "Add a New Product": ["Ongeza bidhaa mpya", "Ajouter un nouveau produit", "添加新商品", "إضافة منتج جديد"],
        "Product Name": ["Jina la bidhaa", "Nom du produit", "商品名称", "اسم المنتج"],
        "Description": ["Maelezo", "Description", "描述", "الوصف"],
        "Price (KSh)": ["Bei (KSh)", "Prix (KSh)", "价格 (KSh)", "السعر (KSh)"],
        "Upload Product Image": ["Pakia picha ya bidhaa", "Téléverser l'image du produit", "上传商品图片", "تحميل صورة المنتج"],
        "Choose a new image to replace the current one, or leave empty to keep it.": ["Chagua picha mpya ili kubadilisha ya sasa, au acha wazi ili kuitunza.", "Choisissez une nouvelle image pour remplacer l'actuelle, ou laissez vide pour la conserver.", "选择新图片以替换当前图片，留空则保留当前图片。", "اختر صورة جديدة لاستبدال الحالية، أو اتركها فارغة للاحتفاظ بها."],
        "Choose a picture from your device. JPG, PNG, GIF, or WEBP, up to 5 MB.": ["Chagua picha kutoka kwenye kifaa chako. JPG, PNG, GIF au WEBP, hadi MB 5.", "Choisissez une image sur votre appareil. JPG, PNG, GIF ou WEBP, jusqu'à 5 Mo.", "从设备中选择图片。支持 JPG、PNG、GIF 或 WEBP，最大 5 MB。", "اختر صورة من جهازك. JPG أو PNG أو GIF أو WEBP، حتى 5 ميجابايت."],
        "Products in the catalog": ["Bidhaa kwenye katalogi", "Produits du catalogue", "目录中的商品", "المنتجات في الكتالوج"],
        "Actions": ["Vitendo", "Actions", "操作", "الإجراءات"],
        "Cancel editing": ["Ghairi uhariri", "Annuler la modification", "取消编辑", "إلغاء التعديل"],
        "Remove this product from the catalog?": ["Uondoe bidhaa hii kwenye katalogi?", "Retirer ce produit du catalogue ?", "要从目录中移除此商品吗？", "هل تريد إزالة هذا المنتج من الكتالوج؟"],
        "Print": ["Chapisha", "Imprimer", "打印", "طباعة"],
        "Paid": ["Imelipwa", "Payé", "已付款", "مدفوع"],
        "Pending": ["Inasubiri", "En attente", "待处理", "قيد الانتظار"],
        "Processing": ["Inachakatwa", "En cours", "处理中", "قيد المعالجة"],
        "Shipped": ["Imesafirishwa", "Expédié", "已发货", "تم الشحن"],
        "Delivered": ["Imefikishwa", "Livré", "已送达", "تم التوصيل"],
        "Failed": ["Imeshindwa", "Échoué", "失败", "فشل"],
        "Home - SamShop": ["Nyumbani - SamShop", "Accueil - SamShop", "首页 - SamShop", "الرئيسية - SamShop"],
        "Products - SamShop": ["Bidhaa - SamShop", "Produits - SamShop", "商品 - SamShop", "المنتجات - SamShop"],
        "Shopping Cart - SamShop": ["Kikapu - SamShop", "Panier - SamShop", "购物车 - SamShop", "السلة - SamShop"],
        "Checkout - SamShop": ["Malipo - SamShop", "Paiement - SamShop", "结账 - SamShop", "الدفع - SamShop"],
        "Contact Us - SamShop": ["Wasiliana nasi - SamShop", "Contactez-nous - SamShop", "联系我们 - SamShop", "اتصل بنا - SamShop"],
        "Login - SamShop": ["Ingia - SamShop", "Connexion - SamShop", "登录 - SamShop", "تسجيل الدخول - SamShop"],
        "Register - SamShop": ["Jisajili - SamShop", "Inscription - SamShop", "注册 - SamShop", "التسجيل - SamShop"],
        "Administrator Dashboard - SamShop": ["Dashibodi ya msimamizi - SamShop", "Tableau administrateur - SamShop", "管理员面板 - SamShop", "لوحة المسؤول - SamShop"],
        "Seller Dashboard - SamShop": ["Dashibodi ya muuzaji - SamShop", "Tableau vendeur - SamShop", "卖家面板 - SamShop", "لوحة البائع - SamShop"],
        "My Account - SamShop": ["Akaunti yangu - SamShop", "Mon compte - SamShop", "我的账户 - SamShop", "حسابي - SamShop"],
        "Manage Products - SamShop": ["Simamia bidhaa - SamShop", "Gérer les produits - SamShop", "管理商品 - SamShop", "إدارة المنتجات - SamShop"],
        "SamShop - Online Shopping": ["SamShop - Ununuzi mtandaoni", "SamShop - Achats en ligne", "SamShop - 网上购物", "SamShop - التسوق عبر الإنترنت"],
        "Your order": ["Agizo lako", "Votre commande", "您的订单", "طلبك"],
        "Order status": ["Hali ya agizo", "Statut de la commande", "订单状态", "حالة الطلب"],
        "Payment status": ["Hali ya malipo", "État du paiement", "付款状态", "حالة الدفع"],
        "Name": ["Jina", "Nom", "姓名", "الاسم"],
        "Action": ["Kitendo", "Action", "操作", "الإجراء"],
        "Order status cannot be moved backwards.": ["Hali ya agizo haiwezi kurudishwa nyuma.", "Le statut d'une commande ne peut pas revenir en arrière.", "订单状态不能回退。", "لا يمكن إرجاع حالة الطلب إلى الوراء."],
        "Choose a valid order and status.": ["Chagua agizo na hali sahihi.", "Choisissez une commande et un statut valides.", "请选择有效订单和状态。", "اختر طلبًا وحالة صالحة."],
        "M-Pesa orders can only be processed after payment is confirmed.": ["Maagizo ya M-Pesa yanaweza kuchakatwa baada ya malipo kuthibitishwa pekee.", "Les commandes M-Pesa ne peuvent être traitées qu'après confirmation du paiement.", "只有确认付款后才能处理 M-Pesa 订单。", "لا يمكن معالجة طلبات إم-بيسا إلا بعد تأكيد الدفع."],
        "Unable to update the order. Please try again.": ["Imeshindikana kusasisha agizo. Tafadhali jaribu tena.", "Impossible de mettre à jour la commande. Veuillez réessayer.", "无法更新订单，请重试。", "تعذر تحديث الطلب. يرجى المحاولة مرة أخرى."],
        "Order status updated.": ["Hali ya agizo imesasishwa.", "Statut de la commande mis à jour.", "订单状态已更新。", "تم تحديث حالة الطلب."],
        "User role updated.": ["Jukumu la mtumiaji limesasishwa.", "Rôle utilisateur mis à jour.", "用户角色已更新。", "تم تحديث دور المستخدم."],
        "Your session expired. Reload the page and try again.": ["Kipindi chako kimeisha. Pakia upya ukurasa na ujaribu tena.", "Votre session a expiré. Rechargez la page et réessayez.", "会话已过期。请重新加载页面并重试。", "انتهت جلستك. أعد تحميل الصفحة وحاول مرة أخرى."],
        "Unable to load the receipt items.": ["Imeshindikana kupakia bidhaa za risiti.", "Impossible de charger les articles du reçu.", "无法加载收据商品。", "تعذر تحميل عناصر الإيصال."],
        "Unable to prepare the receipt.": ["Imeshindikana kuandaa risiti.", "Impossible de préparer le reçu.", "无法准备收据。", "تعذر إعداد الإيصال."],
        "Total paid:": ["Jumla iliyolipwa:", "Total payé :", "已付总额：", "إجمالي المبلغ المدفوع:"],
        "Submitted:": ["Imetumwa:", "Envoyé le :", "提交时间：", "تاريخ الإرسال:"],
        "Name:": ["Jina:", "Nom :", "姓名：", "الاسم:"],
        "Email:": ["Barua pepe:", "E-mail :", "电子邮箱：", "البريد الإلكتروني:"],
        "Subject:": ["Mada:", "Sujet :", "主题：", "الموضوع:"],
        "Message:": ["Ujumbe:", "Message :", "留言：", "الرسالة:"],
        "The shop could not check this address.": ["Duka halikuweza kukagua anwani hii.", "La boutique n'a pas pu vérifier cette adresse.", "商店无法检查此地址。", "تعذر على المتجر التحقق من هذا العنوان."],
        "Name is required.": ["Jina linahitajika.", "Le nom est obligatoire.", "姓名为必填项。", "الاسم مطلوب."],
        "A valid email is required.": ["Barua pepe sahihi inahitajika.", "Une adresse e-mail valide est obligatoire.", "请填写有效的电子邮箱。", "يلزم إدخال بريد إلكتروني صالح."],
        "Subject is required.": ["Mada inahitajika.", "Le sujet est obligatoire.", "主题为必填项。", "الموضوع مطلوب."],
        "Message is required.": ["Ujumbe unahitajika.", "Le message est obligatoire.", "留言为必填项。", "الرسالة مطلوبة."],
        "Unable to send your message. Please try again.": ["Imeshindikana kutuma ujumbe wako. Tafadhali jaribu tena.", "Impossible d'envoyer votre message. Veuillez réessayer.", "无法发送留言，请重试。", "تعذر إرسال رسالتك. يرجى المحاولة مرة أخرى."],
        "Password must be at least 6 characters.": ["Nenosiri lazima liwe na angalau herufi 6.", "Le mot de passe doit contenir au moins 6 caractères.", "密码至少需要 6 个字符。", "يجب ألا تقل كلمة المرور عن 6 أحرف."],
        "Passwords do not match.": ["Manenosiri hayalingani.", "Les mots de passe ne correspondent pas.", "两次输入的密码不一致。", "كلمتا المرور غير متطابقتين."],
        "An account already exists with that email.": ["Akaunti yenye barua pepe hiyo tayari ipo.", "Un compte existe déjà avec cette adresse e-mail.", "此邮箱已注册账户。", "يوجد حساب بهذا البريد الإلكتروني بالفعل."],
        "Unable to create account.": ["Imeshindikana kufungua akaunti.", "Impossible de créer le compte.", "无法创建账户。", "تعذر إنشاء الحساب."],
        "That product could not be found.": ["Bidhaa hiyo haikupatikana.", "Ce produit est introuvable.", "找不到该商品。", "لم يتم العثور على هذا المنتج."],
        "Choose a product to remove.": ["Chagua bidhaa ya kuondoa.", "Choisissez un produit à supprimer.", "请选择要移除的商品。", "اختر منتجًا لإزالته."],
        "Unable to remove that product. It may have already been removed.": ["Imeshindikana kuondoa bidhaa hiyo. Huenda tayari imeondolewa.", "Impossible de supprimer ce produit. Il a peut-être déjà été supprimé.", "无法移除该商品，它可能已被移除。", "تعذر إزالة هذا المنتج. ربما تمت إزالته بالفعل."],
        "Unable to prepare the product removal.": ["Imeshindikana kuandaa uondoaji wa bidhaa.", "Impossible de préparer la suppression du produit.", "无法准备移除商品。", "تعذر إعداد إزالة المنتج."],
        "Enter a product name (up to 150 characters).": ["Weka jina la bidhaa (hadi herufi 150).", "Saisissez le nom du produit (150 caractères maximum).", "请输入商品名称（最多 150 个字符）。", "أدخل اسم المنتج (حتى 150 حرفًا)."],
        "Enter a product description.": ["Weka maelezo ya bidhaa.", "Saisissez une description du produit.", "请输入商品描述。", "أدخل وصف المنتج."],
        "Enter a price greater than zero.": ["Weka bei iliyo zaidi ya sifuri.", "Saisissez un prix supérieur à zéro.", "请输入大于零的价格。", "أدخل سعرًا أكبر من صفر."],
        "Choose a product to edit.": ["Chagua bidhaa ya kuhariri.", "Choisissez un produit à modifier.", "请选择要编辑的商品。", "اختر منتجًا لتعديله."],
        "Choose a product image to upload.": ["Chagua picha ya bidhaa ya kupakia.", "Choisissez une image du produit à téléverser.", "请选择要上传的商品图片。", "اختر صورة المنتج لتحميلها."],
        "The image is too large. Choose an image no larger than 5 MB.": ["Picha ni kubwa mno. Chagua picha isiyozidi MB 5.", "L'image est trop volumineuse. Choisissez une image de 5 Mo maximum.", "图片过大，请选择不超过 5 MB 的图片。", "الصورة كبيرة جدًا. اختر صورة لا يتجاوز حجمها 5 ميجابايت."],
        "The image could not be uploaded. Please try again.": ["Picha haikuweza kupakiwa. Tafadhali jaribu tena.", "Impossible de téléverser l'image. Veuillez réessayer.", "无法上传图片，请重试。", "تعذر تحميل الصورة. يرجى المحاولة مرة أخرى."],
        "Choose a valid image file to upload.": ["Chagua faili halali la picha la kupakia.", "Choisissez un fichier image valide à téléverser.", "请选择有效的图片文件上传。", "اختر ملف صورة صالحًا للتحميل."],
        "Choose a valid JPG, PNG, GIF, or WEBP image.": ["Chagua picha halali ya JPG, PNG, GIF au WEBP.", "Choisissez une image JPG, PNG, GIF ou WEBP valide.", "请选择有效的 JPG、PNG、GIF 或 WEBP 图片。", "اختر صورة JPG أو PNG أو GIF أو WEBP صالحة."],
        "Unable to save the uploaded image. Check that the images folder is writable.": ["Imeshindikana kuhifadhi picha. Hakikisha folda ya images inaweza kuandikwa.", "Impossible d'enregistrer l'image. Vérifiez que le dossier images est accessible en écriture.", "无法保存图片，请检查 images 文件夹是否可写。", "تعذر حفظ الصورة. تحقق من أن مجلد images قابل للكتابة."],
        "Unable to save the product. Please check the details and try again.": ["Imeshindikana kuhifadhi bidhaa. Kagua maelezo na ujaribu tena.", "Impossible d'enregistrer le produit. Vérifiez les informations et réessayez.", "无法保存商品，请检查信息后重试。", "تعذر حفظ المنتج. تحقق من التفاصيل وحاول مرة أخرى."],
        "Product added.": ["Bidhaa imeongezwa.", "Produit ajouté.", "商品已添加。", "تمت إضافة المنتج."],
        "Product updated.": ["Bidhaa imesasishwa.", "Produit mis à jour.", "商品已更新。", "تم تحديث المنتج."],
        "Product removed.": ["Bidhaa imeondolewa.", "Produit supprimé.", "商品已移除。", "تمت إزالة المنتج."],
        "Choose a valid product action.": ["Chagua kitendo sahihi cha bidhaa.", "Choisissez une action valide pour le produit.", "请选择有效的商品操作。", "اختر إجراءً صالحًا للمنتج."],
        "Administrator Setup - SamShop": ["Usanidi wa msimamizi - SamShop", "Configuration administrateur - SamShop", "管理员设置 - SamShop", "إعداد المسؤول - SamShop"],
        "Administrator login is ready": ["Kuingia kwa msimamizi kumekamilika", "La connexion administrateur est prête", "管理员登录已准备就绪", "تسجيل دخول المسؤول جاهز"],
        "You can now sign in with the email and password you just set.": ["Sasa unaweza kuingia kwa barua pepe na nenosiri uliloweka.", "Vous pouvez maintenant vous connecter avec l'adresse e-mail et le mot de passe définis.", "现在可以使用刚设置的邮箱和密码登录。", "يمكنك الآن تسجيل الدخول بالبريد الإلكتروني وكلمة المرور اللذين عينتهما."],
        "Go to Login": ["Nenda kwenye ukurasa wa kuingia", "Aller à la connexion", "前往登录", "الانتقال إلى تسجيل الدخول"],
        "Administrator setup is unavailable": ["Usanidi wa msimamizi haupatikani", "Configuration administrateur indisponible", "管理员设置不可用", "إعداد المسؤول غير متاح"],
        "For safety, create the first administrator from the computer running this shop.": ["Kwa usalama, fungua akaunti ya kwanza ya msimamizi kwenye kompyuta inayoendesha duka hili.", "Pour votre sécurité, créez le premier administrateur depuis l'ordinateur qui héberge cette boutique.", "为确保安全，请在运行此商店的电脑上创建首位管理员。", "لأمانك، أنشئ حساب المسؤول الأول من الكمبيوتر الذي يشغّل هذا المتجر."],
        "An administrator account already exists. Sign in and use the administrator dashboard to manage the shop.": ["Akaunti ya msimamizi tayari ipo. Ingia na utumie dashibodi kusimamia duka.", "Un compte administrateur existe déjà. Connectez-vous et utilisez le tableau de bord pour gérer la boutique.", "管理员账户已存在。请登录并使用管理面板管理商店。", "يوجد حساب مسؤول بالفعل. سجّل الدخول واستخدم لوحة الإدارة لإدارة المتجر."],
        "Change Administrator Login": ["Badilisha kuingia kwa msimamizi", "Modifier la connexion administrateur", "更改管理员登录信息", "تغيير تسجيل دخول المسؤول"],
        "Set Up Administrator": ["Sanidi msimamizi", "Configurer l'administrateur", "设置管理员", "إعداد المسؤول"],
        "Confirm the existing administrator account before replacing its login details.": ["Thibitisha akaunti iliyopo ya msimamizi kabla ya kubadilisha maelezo yake ya kuingia.", "Confirmez le compte administrateur existant avant de modifier ses identifiants.", "更改登录信息前，请先验证现有管理员账户。", "أكد حساب المسؤول الحالي قبل تغيير بيانات تسجيل الدخول."],
        "Current Administrator Email": ["Barua pepe ya sasa ya msimamizi", "E-mail administrateur actuel", "当前管理员邮箱", "البريد الإلكتروني الحالي للمسؤول"],
        "Current Administrator Password": ["Nenosiri la sasa la msimamizi", "Mot de passe administrateur actuel", "当前管理员密码", "كلمة مرور المسؤول الحالية"],
        "Create the first administrator account for this shop. Your password is stored as a secure hash.": ["Fungua akaunti ya kwanza ya msimamizi wa duka hili. Nenosiri lako litahifadhiwa kwa njia salama.", "Créez le premier compte administrateur de cette boutique. Votre mot de passe sera stocké sous forme chiffrée.", "为此商店创建首个管理员账户。密码将以安全哈希形式保存。", "أنشئ حساب المسؤول الأول لهذا المتجر. سيتم حفظ كلمة المرور بصيغة تجزئة آمنة."],
        "New Password": ["Nenosiri jipya", "Nouveau mot de passe", "新密码", "كلمة مرور جديدة"],
        "Confirm New Password": ["Thibitisha nenosiri jipya", "Confirmer le nouveau mot de passe", "确认新密码", "تأكيد كلمة المرور الجديدة"],
        "Create Administrator": ["Fungua akaunti ya msimamizi", "Créer l'administrateur", "创建管理员", "إنشاء مسؤول"],
        "Update Administrator Login": ["Sasisha kuingia kwa msimamizi", "Mettre à jour la connexion administrateur", "更新管理员登录信息", "تحديث تسجيل دخول المسؤول"],
        "Enter your name (up to 100 characters).": ["Weka jina lako (hadi herufi 100).", "Saisissez votre nom (100 caractères maximum).", "请输入姓名（最多 100 个字符）。", "أدخل اسمك (حتى 100 حرف)."],
        "Enter a valid email address.": ["Weka anwani sahihi ya barua pepe.", "Saisissez une adresse e-mail valide.", "请输入有效的电子邮箱地址。", "أدخل عنوان بريد إلكتروني صالحًا."],
        "Choose a password with at least 12 characters.": ["Chagua nenosiri lenye angalau herufi 12.", "Choisissez un mot de passe d'au moins 12 caractères.", "请设置至少 12 个字符的密码。", "اختر كلمة مرور لا تقل عن 12 حرفًا."],
        "The passwords do not match.": ["Manenosiri hayalingani.", "Les mots de passe ne correspondent pas.", "两次输入的密码不一致。", "كلمتا المرور غير متطابقتين."],
        "Enter the current administrator email and password to change the login.": ["Weka barua pepe na nenosiri la sasa la msimamizi ili kubadilisha kuingia.", "Saisissez l'adresse e-mail et le mot de passe actuels pour modifier la connexion.", "请输入当前管理员邮箱和密码以更改登录信息。", "أدخل البريد الإلكتروني وكلمة المرور الحاليين للمسؤول لتغيير بيانات الدخول."],
        "An account already uses that email address.": ["Akaunti nyingine tayari inatumia barua pepe hiyo.", "Un autre compte utilise déjà cette adresse e-mail.", "该邮箱已被其他账户使用。", "هناك حساب آخر يستخدم هذا البريد الإلكتروني بالفعل."],
        "Unable to save the administrator account. Please try again.": ["Imeshindikana kuhifadhi akaunti ya msimamizi. Tafadhali jaribu tena.", "Impossible d'enregistrer le compte administrateur. Veuillez réessayer.", "无法保存管理员账户，请重试。", "تعذر حفظ حساب المسؤول. يرجى المحاولة مرة أخرى."],
        "Current image for": ["Picha ya sasa ya", "Image actuelle de", "当前图片：", "الصورة الحالية لـ"],
        "Update status for order": ["Sasisha hali ya agizo", "Mettre à jour le statut de la commande", "更新订单状态", "تحديث حالة الطلب"],
        "Email Address": ["Anwani ya barua pepe", "Adresse e-mail", "电子邮箱", "البريد الإلكتروني"],
        "Admin Dashboard": ["Dashibodi ya msimamizi", "Tableau de bord administrateur", "管理员面板", "لوحة المسؤول"],
        "Shop Products": ["Nunua bidhaa", "Voir les produits", "选购商品", "تسوق المنتجات"],
        "Unable to check administrator accounts. Please try again later.": ["Imeshindikana kuangalia akaunti za wasimamizi. Tafadhali jaribu tena baadaye.", "Impossible de vérifier les comptes administrateur. Veuillez réessayer plus tard.", "无法检查管理员账户，请稍后重试。", "تعذر التحقق من حسابات المسؤولين. يرجى المحاولة لاحقًا."],
        "Unable to check that email address. Please try again.": ["Imeshindikana kukagua anwani hiyo ya barua pepe. Tafadhali jaribu tena.", "Impossible de vérifier cette adresse e-mail. Veuillez réessayer.", "无法检查该邮箱地址，请重试。", "تعذر التحقق من عنوان البريد الإلكتروني. يرجى المحاولة مرة أخرى."],
        "An account already uses that email. Sign in to that account first.": ["Akaunti tayari inatumia barua pepe hiyo. Ingia kwenye akaunti hiyo kwanza.", "Un compte utilise déjà cette adresse. Connectez-vous d'abord à ce compte.", "已有账户使用此邮箱，请先登录该账户。", "يوجد حساب يستخدم هذا البريد بالفعل. سجّل الدخول إلى ذلك الحساب أولًا."],
        "Unable to set up administrator access. Please try again.": ["Imeshindikana kusanidi ufikiaji wa msimamizi. Tafadhali jaribu tena.", "Impossible de configurer l'accès administrateur. Veuillez réessayer.", "无法设置管理员权限，请重试。", "تعذر إعداد وصول المسؤول. يرجى المحاولة مرة أخرى."],
        "Unable to check your login. Please try again.": ["Imeshindikana kukagua kuingia kwako. Tafadhali jaribu tena.", "Impossible de vérifier votre connexion. Veuillez réessayer.", "无法验证登录信息，请重试。", "تعذر التحقق من تسجيل دخولك. يرجى المحاولة مرة أخرى."],
        "This order is not eligible for an M-Pesa retry.": ["Agizo hili haliwezi kujaribiwa tena kwa M-Pesa.", "Cette commande ne peut pas faire l'objet d'une nouvelle tentative M-Pesa.", "此订单无法重试 M-Pesa 付款。", "لا يمكن إعادة محاولة الدفع عبر إم-بيسا لهذا الطلب."],
        "Your checkout session expired. Please reload the page and try again.": ["Kipindi chako cha malipo kimeisha. Pakia upya ukurasa na ujaribu tena.", "Votre session de paiement a expiré. Rechargez la page et réessayez.", "结账会话已过期。请重新加载页面并重试。", "انتهت جلسة الدفع. أعد تحميل الصفحة وحاول مرة أخرى."],
        "We could not restart your M-Pesa payment. Please try again.": ["Hatukuweza kuanzisha tena malipo yako ya M-Pesa. Tafadhali jaribu tena.", "Impossible de relancer votre paiement M-Pesa. Veuillez réessayer.", "无法重新发起 M-Pesa 付款，请重试。", "تعذر إعادة بدء الدفع عبر إم-بيسا. يرجى المحاولة مرة أخرى."],
        "We could not start your M-Pesa payment. Please check the number and try again.": ["Hatukuweza kuanzisha malipo ya M-Pesa. Kagua nambari na ujaribu tena.", "Impossible de démarrer votre paiement M-Pesa. Vérifiez le numéro et réessayez.", "无法发起 M-Pesa 付款，请检查号码后重试。", "تعذر بدء الدفع عبر إم-بيسا. تحقق من الرقم وحاول مرة أخرى."],
        "Enter a valid Kenyan phone number, such as 0712345678.": ["Weka nambari sahihi ya simu ya Kenya, kama 0712345678.", "Saisissez un numéro kényan valide, par exemple 0712345678.", "请输入有效的肯尼亚电话号码，例如 0712345678。", "أدخل رقم هاتف كيني صالحًا، مثل 0712345678."],
        "Enter a delivery address (up to 4,000 characters).": ["Weka anwani ya uwasilishaji (hadi herufi 4,000).", "Saisissez une adresse de livraison (4 000 caractères maximum).", "请输入配送地址（最多 4,000 个字符）。", "أدخل عنوان التوصيل (حتى 4000 حرف)."],
        "Choose a payment method.": ["Chagua njia ya malipo.", "Choisissez un mode de paiement.", "请选择付款方式。", "اختر طريقة الدفع."],
        "Your cart is empty.": ["Kikapu chako ni tupu.", "Votre panier est vide.", "购物车为空。", "سلتك فارغة."],
        "M-Pesa requires a whole-number amount in KSh. Choose Cash on Delivery for this order.": ["M-Pesa inahitaji kiasi kizima cha KSh. Chagua kulipa ukiletewa kwa agizo hili.", "M-Pesa exige un montant entier en KSh. Choisissez le paiement à la livraison pour cette commande.", "M-Pesa 付款金额必须为整数 KSh。此订单请选择货到付款。", "يتطلب إم-بيسا مبلغًا صحيحًا كاملًا بالشلن. اختر الدفع عند الاستلام لهذا الطلب."],
        "We could not save your order. Please try again.": ["Hatukuweza kuhifadhi agizo lako. Tafadhali jaribu tena.", "Impossible d'enregistrer votre commande. Veuillez réessayer.", "无法保存订单，请重试。", "تعذر حفظ طلبك. يرجى المحاولة مرة أخرى."],
        "Unable to load products. Please try again later.": ["Imeshindikana kupakia bidhaa. Tafadhali jaribu tena baadaye.", "Impossible de charger les produits. Veuillez réessayer plus tard.", "无法加载商品，请稍后重试。", "تعذر تحميل المنتجات. يرجى المحاولة لاحقًا."],
        "Order status:": ["Hali ya agizo:", "Statut de la commande :", "订单状态：", "حالة الطلب:"],
        "Receipt number:": ["Nambari ya risiti:", "Numéro du reçu :", "收据编号：", "رقم الإيصال:"]
    };

    const locale = () => languages[document.documentElement.lang] === undefined
        ? "en"
        : document.documentElement.lang;

    const translationKeys = Object.keys(translations).sort((first, second) => second.length - first.length);

    function translate(value, language) {
        const key = value.trim();
        if (!key || language === "en") {
            return value;
        }
        const leading = value.match(/^\s*/)[0];
        const trailing = value.match(/\s*$/)[0];
        const match = translations[key] ? key : translationKeys.find((phrase) =>
            key.startsWith(phrase) && /^[\s:,.!?·]/.test(key.slice(phrase.length))
        );
        if (!match) {
            return value;
        }
        return leading + translations[match][languages[language]] + key.slice(match.length) + trailing;
    }

    const originalText = new WeakMap();
    const originalAttributes = new WeakMap();
    const originalTitle = document.title;

    function translatePage(language) {
        document.documentElement.lang = language;
        document.documentElement.dir = language === "ar" ? "rtl" : "ltr";

        const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
        let node;
        while ((node = walker.nextNode())) {
            const parent = node.parentElement;
            if (!parent || parent.closest("script, style, textarea, [data-no-translate]")) {
                continue;
            }
            if (!originalText.has(node)) {
                originalText.set(node, node.nodeValue);
            }
            node.nodeValue = translate(originalText.get(node), language);
        }

        document.querySelectorAll("[placeholder], [title], [aria-label], input[type=submit][value]").forEach((element) => {
            ["placeholder", "title", "aria-label", "value"].forEach((attribute) => {
                if (!element.hasAttribute(attribute)) {
                    return;
                }
                let values = originalAttributes.get(element);
                if (!values) {
                    values = {};
                    originalAttributes.set(element, values);
                }
                if (values[attribute] === undefined) {
                    values[attribute] = element.getAttribute(attribute);
                }
                element.setAttribute(attribute, translate(values[attribute], language));
            });
        });

        document.title = translate(originalTitle, language);
        const languageControl = document.getElementById("site-language");
        if (languageControl) {
            languageControl.value = language;
        }
        updateResponsiveTableLabels();
    }

    function updateResponsiveTableLabels() {
        document.querySelectorAll(".table-wrap table").forEach((table) => {
            const headings = Array.from(table.querySelectorAll("thead th"), (heading) => heading.textContent.trim());
            table.querySelectorAll("tbody tr").forEach((row) => {
                Array.from(row.cells).forEach((cell, index) => {
                    if (headings[index]) {
                        cell.setAttribute("data-label", headings[index]);
                    }
                });
            });
        });
    }

    const languageControl = document.getElementById("site-language");
    const savedLanguage = localStorage.getItem("samshop-language");
    const initialLanguage = Object.prototype.hasOwnProperty.call(languages, savedLanguage) || savedLanguage === "en"
        ? savedLanguage
        : "en";

    translatePage(initialLanguage);

    if (languageControl) {
        languageControl.addEventListener("change", () => {
            localStorage.setItem("samshop-language", languageControl.value);
            translatePage(languageControl.value);
        });
    }

    document.querySelectorAll("[data-confirm]").forEach((element) => {
        element.addEventListener("submit", (event) => {
            if (!window.confirm(translate(element.dataset.confirm, locale()))) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll("[data-print]").forEach((button) => {
        button.addEventListener("click", () => window.print());
    });
})();
