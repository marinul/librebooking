<?php

require_once('Language.php');
require_once('en_gb.php');

class ro_ro extends en_gb
{
    public function __construct()
    {
        parent::__construct();
    }

    protected function _LoadStrings()
    {
        $strings = parent::_LoadStrings();

        $strings['FirstName'] = 'Nume';
        $strings['LastName'] = 'Prenume';
        $strings['Timezone'] = 'Fus orar';
        $strings['Edit'] = 'Modifică';
        $strings['Change'] = 'Schimbă';
        $strings['Rename'] = 'Redenumește';
        $strings['Remove'] = 'Elimină';
        $strings['Delete'] = 'Șterge';
        $strings['Update'] = 'Actualizează';
        $strings['Cancel'] = 'Renunță';
        $strings['Name'] = 'Nume';
        $strings['Yes'] = 'da';
        $strings['No'] = 'nu';
        $strings['FirstNameRequired'] = 'Nume obligatoriu.';
        $strings['LastNameRequired'] = 'Prenume obligatoriu.';
        $strings['PwMustMatch'] = 'Parola trebuie sa se potrivească.';
        $strings['ValidEmailRequired'] = 'E necesară o adresă de e-mail validă.';
        $strings['UniqueEmailRequired'] = 'Această adresă e-mail este deja înregistrată.';
        $strings['UniqueUsernameRequired'] = 'Acest username este deja înregistrat.';
        $strings['UserNameRequired'] = 'Username obligatoriu.';
        $strings['CaptchaMustMatch'] = 'Tasteaza de caracterele din imaginea de securitate întocmai cum arată.';
        $strings['Today'] = 'Azi';
        $strings['Week'] = 'Săptămână';
        $strings['Month'] = 'Lună';
        $strings['BackToCalendar'] = 'Înapoi la calendar';
        $strings['BeginDate'] = 'Start';
        $strings['EndDate'] = 'Stop';
        $strings['Username'] = 'Username';
        $strings['Password'] = 'Parolă';
        $strings['PasswordConfirmation'] = 'Confirmă parola';
        $strings['DefaultPage'] = 'Pagina de start implicită';
        $strings['ScheduleCalendar'] = 'Calendar programări';
        $strings['Registration'] = 'Înregistrare';
        $strings['NoAnnouncements'] = 'Nu sunt anunțuri';
        $strings['Announcements'] = 'Anunțuri';
        $strings['NoUpcomingReservations'] = 'Nu ai rezervări în viitorul apropiat';
        $strings['UpcomingReservations'] = 'Rezervări viitoare';
        $strings['AllUpcomingReservations'] = 'Toate rezervările viitoare';
        $strings['ShowHide'] = 'Arată/Ascunde';
        $strings['Error'] = 'Eroare';
        $strings['ReturnToPreviousPage'] = 'Intoarce-te la ultima pagină în care te-ai aflat';
        $strings['UnknownError'] = 'Eroare necunoscută';
        $strings['InsufficientPermissionsError'] = 'NU ai permisiunea sa accesezi această resursă';
        $strings['MissingReservationResourceError'] = 'NU ai selectat o resursă';
        $strings['MissingReservationScheduleError'] = 'NU ai selectat o rezervare';
        $strings['DoesNotRepeat'] = 'NU repeta';
        $strings['Daily'] = 'Zilnic';
        $strings['Weekly'] = 'Săptămânal';
        $strings['Monthly'] = 'Lunar';
        $strings['Yearly'] = 'Anual';
        $strings['RepeatPrompt'] = 'Repetă';
        $strings['hours'] = 'ore';
        $strings['days'] = 'zile';
        $strings['weeks'] = 'săptămâni';
        $strings['months'] = 'luni';
        $strings['years'] = 'ani';
        $strings['day'] = 'zi';
        $strings['week'] = 'săptămână';
        $strings['month'] = 'lună';
        $strings['year'] = 'an';
        $strings['repeatDayOfMonth'] = 'zi a lunii';
        $strings['repeatDayOfWeek'] = 'zi a săptămânii';
        $strings['RepeatUntilPrompt'] = 'Până la';
        $strings['RepeatEveryPrompt'] = 'Fiecare';
        $strings['RepeatDaysPrompt'] = 'Pe';
        $strings['CreateReservationHeading'] = 'Creează o nouă rezervare';
        $strings['EditReservationHeading'] = 'Modifică rezervarea %s';
        $strings['ViewReservationHeading'] = 'Vezi rezervarea %s';
        $strings['ReservationErrors'] = 'Schimbă rezervarea';
        $strings['Create'] = 'Creează';
        $strings['ThisInstance'] = 'Doar acest exemplu';
        $strings['AllInstances'] = 'Toate repetările';
        $strings['FutureInstances'] = 'Repetările viitoare';
        $strings['Print'] = 'Printează';
        $strings['ShowHideNavigation'] = 'Arată/Ascunde Navigare';
        $strings['ReferenceNumber'] = 'Număr de referință';
        $strings['Tomorrow'] = 'Mâine';
        $strings['LaterThisWeek'] = 'Sfârșitul acestei săptămâni';
        $strings['NextWeek'] = 'Săptămâna urmatoare';
        $strings['SignOut'] = 'Log Out';
        $strings['LayoutDescription'] = 'Începe cu ziua de %s, arată %s zile';
        $strings['AllResources'] = 'Toate resursele';
        $strings['TakeOffline'] = 'Deconectare';
        $strings['BringOnline'] = 'Conectare';
        $strings['AddImage'] = 'Adaugă imagine';
        $strings['NoImage'] = 'Nicio imagine atribuită';
        $strings['Move'] = 'Treci mai departe';
        $strings['AppearsOn'] = 'Apare pe %s';
        $strings['Location'] = 'Locația';
        $strings['NoLocationLabel'] = '(nicio locație setată)';
        $strings['Contact'] = 'Contact';
        $strings['NoContactLabel'] = '(nicio informație de contact)';
        $strings['Description'] = 'Descriere';
        $strings['NoDescriptionLabel'] = '(nicio descriere)';
        $strings['Notes'] = 'Cod de acces';
        $strings['NoNotesLabel'] = '(nicio nota)';
        $strings['NoTitleLabel'] = '(niciun titlu)';
        $strings['UsageConfiguration'] = 'Configurarea de utilizare';
        $strings['ChangeConfiguration'] = 'Schimbă configurarea';
        $strings['ResourceMinLength'] = 'Rezervările trebuie sa fie de cel puțin %s';
        $strings['ResourceMinLengthNone'] = 'Nu este prevazută o durată minimă de rezervare';
        $strings['ResourceMaxLength'] = 'Rezervarea nu poate dura mai mult de %s';
        $strings['ResourceMaxLengthNone'] = 'Nu este prevăzută o durată maximă de rezervare';
        $strings['ResourceRequiresApproval'] = 'Rezervarea trebuie aprobată';
        $strings['ResourceRequiresApprovalNone'] = 'Rezervarea nu necesită aprobare';
        $strings['ResourcePermissionAutoGranted'] = 'Autorizații acordate în mod automat';
        $strings['ResourcePermissionNotAutoGranted'] = 'Permisiunea nu se acordă automat';
        $strings['ResourceMinNotice'] = 'Rezervările trebuie facute cu cel puțin %s înainte de ora de început';
        $strings['ResourceMinNoticeNone'] = 'Rezervările se pot face până la ora de început';
        $strings['ResourceMinNoticeUpdate'] = 'Rezervările trebuie actualizate cu cel puțin %s înainte de ora de început';
        $strings['ResourceMinNoticeNoneUpdate'] = 'Rezervările pot fi actualizate până la ora de început';
        $strings['ResourceMinNoticeDelete'] = 'Rezervările pot fi șterse cu cel puțin %s înainte de ora de început';
        $strings['ResourceMinNoticeNoneDelete'] = 'Rezervările pot fi șterse până la ora de început';
        $strings['ResourceMaxNotice'] = 'Rezervarea nu trebuie să se termine mai târziu de %s din momentul actual';
        $strings['ResourceMaxNoticeNone'] = 'Rezervările se pot termina în orice moment in viitor';
        $strings['ResourceBufferTime'] = 'Trebuie să existe %s între rezervări';
        $strings['ResourceBufferTimeNone'] = 'Nu trebuie timp liber între rezervări';
        $strings['ResourceAllowMultiDay'] = 'Rezervările se pot face pe mai multe zile';
        $strings['ResourceNotAllowMultiDay'] = 'Rezervările nu pot fi făcute pe mai multe zile';
        $strings['ResourceCapacity'] = 'Această sală are o capacitate de %s persoane';
        $strings['ResourceCapacityNone'] = 'Această sală are o capacitate nelimitată';
        $strings['AddNewResource'] = 'Adaugă resursă nouă';
        $strings['AddNewUser'] = 'Adaugă un nou utilizator';
        $strings['AddResource'] = 'Adaugă sală';
        $strings['Capacity'] = 'Capacitate';
        $strings['Access'] = 'Acces';
        $strings['Duration'] = 'Durată';
        $strings['Active'] = 'Activ';
        $strings['Inactive'] = 'Inactiv';
        $strings['LastLogin'] = 'Ultima Logare';
	    $strings['Search'] = 'Caută';
        $strings['ResourcePermissions'] = 'Permesiuni sală';
        $strings['Groups'] = 'Grupuri';
        $strings['AllUsers'] = 'Toți utilizatorii';
        $strings['AllGroups'] = 'Toate grupurile';
        $strings['AllSchedules'] = 'Toate programările';
        $strings['UsernameOrEmail'] = 'Username sau Email';
        $strings['Members'] = 'Membri';
        $strings['QuickSlotCreation'] = 'Creați sloturi de %s minute între %s și %s';
        $strings['ApplyUpdatesTo'] = 'Aplică actualizare la ';
        $strings['CancelParticipation'] = 'Șterge participarea';
        $strings['Attending'] = 'Participă';
        $strings['QuotaConfiguration'] = 'Pe %s pentru %s utilizatori %s sunt limitate la %s %s pe %s';
        $strings['reservations'] = 'rezervări';
        $strings['ChangeCalendar'] = 'Schimbă calendar';
        $strings['AddQuota'] = 'Adaugă cotă';
        $strings['FindUser'] = 'Caută utilizator';
        $strings['Created'] = 'Creat';
        $strings['LastModified'] = 'Ultima modificare';
        $strings['GroupName'] = 'Nume grup';
        $strings['GroupMembers'] = 'Membri grup';
        $strings['GroupRoles'] = 'Roluri grup';
        $strings['GroupAdmin'] = 'Administrator grup';
        $strings['Actions'] = 'Acțiuni';
        $strings['CurrentPassword'] = 'Parola actuală';
        $strings['NewPassword'] = 'Parola nouă';
        $strings['InvalidPassword'] = 'Parola actuală nu este valida';
        $strings['PasswordChangedSuccessfully'] = 'Parola a fost schimbată cu succes';
        $strings['SignedInAs'] = 'Logat ca și';
        $strings['NotSignedIn'] = 'Nu sunteți logat';
        $strings['ReservationTitle'] = 'Titlul rezervării';
        $strings['ReservationDescription'] = 'Descrierea rezervării';
        $strings['ResourceList'] = 'Lista sălilor';
        $strings['Accessories'] = 'Accesorii';
        $strings['Add'] = 'Adaugă';
        $strings['InvitationList'] = 'Invitați';
        $strings['AccessoryName'] = 'Nume Accesoriu';
        $strings['QuantityAvailable'] = 'Cantitate disponibilă';
        $strings['Resources'] = 'Săli';
        $strings['Participants'] = 'Participanți';
        $strings['User'] = 'Utilizator';
        $strings['Resource'] = 'Sală';
        $strings['Status'] = 'Status';
        $strings['Approve'] = 'Aprobă';
        $strings['ResetPassword'] = 'Resetează parola';
        $strings['Page'] = 'Pagină';
        $strings['Rows'] = 'Rânduri';
        $strings['Unlimited'] = 'Nelimitat';
        $strings['Email'] = 'Email';
        $strings['EmailAddress'] = 'Adresă email';
        $strings['Phone'] = 'Telefon';
        $strings['Organization'] = 'Trupa';
        $strings['Position'] = 'Poziția';
        $strings['Language'] = 'Limbă';
        $strings['Permissions'] = 'Permisiuni';
        $strings['Reset'] = 'Reset';
        $strings['FindGroup'] = 'Caută grup';
        $strings['Manage'] = 'Gestionează';
        $strings['None'] = 'Nimeni';
        $strings['AddToOutlook'] = 'Adaugă la Outlook';
        $strings['Done'] = 'Gata';
        $strings['RememberMe'] = 'Ține-mă minte';
        $strings['FirstTimeUser?'] = 'Utilizator nou?';
        $strings['CreateAnAccount'] = 'Creeaza un cont';
        $strings['ViewSchedule'] = 'Vezi programarea';
        $strings['ForgotMyPassword'] = 'Am uitat parola';
        $strings['YouWillBeEmailedANewPassword'] = 'Iți va fi trimisă pe e-mail o parolă aleatorie';
        $strings['Close'] = 'Închide';
        $strings['ExportToCSV'] = 'Exportă in CSV';
        $strings['OK'] = 'OK';
        $strings['Working'] = 'Lucrează';
        $strings['Login'] = 'Login';
        $strings['AdditionalInformation'] = 'Informații adiționale';
        $strings['AllFieldsAreRequired'] = 'toate câmpurile sunt obligatorii';
        $strings['Optional'] = 'opțional';
        $strings['YourProfileWasUpdated'] = 'Profilul tău a fost actualizat';
        $strings['YourSettingsWereUpdated'] = 'Setările tale au fost actualizate';
        $strings['Register'] = 'Înregistrează-te';
        $strings['SecurityCode'] = 'Cod de siguranță';
        $strings['ReservationCreatedPreference'] = 'Când am creat o rezervare sau a fost creată una în numele meu';
        $strings['ReservationUpdatedPreference'] = 'Când am modificat o rezervare sau a fost modificată una în numele meu';
        $strings['ReservationDeletedPreference'] = 'Când am șters o rezervare sau a fost ștearsă una în numele meu';
        $strings['ReservationApprovalPreference'] = 'Când rezervarea mea așteaptă să fie aprobată';
        $strings['PreferenceSendEmail'] = 'Trimite-mi un e-mail';
        $strings['PreferenceNoEmail'] = 'Nu-mi trimite notificare';
        $strings['ReservationCreated'] = 'Rezervarea ta a fost creată!';
        $strings['ReservationUpdated'] = 'Rezervarea ta a fost actualizată!';
        $strings['ReservationRemoved'] = 'Rezervarea ta a fost ștearsă';
        $strings['YourReferenceNumber'] = 'Numărul tău de referință este %s';
        $strings['ChangeUser'] = 'Schimbă utilizator';
        $strings['MoreResources'] = 'Mai multe resurse';
        $strings['ReservationLength'] = 'Lungimea rezervării';
        $strings['ParticipantList'] = 'Listă participanți';
        $strings['AddParticipants'] = 'Adaugă Participanți';
        $strings['InviteOthers'] = 'Invită-i alții';
        $strings['AddResources'] = 'Adaugă resurse';
        $strings['ResourceGroupPurpose'] = 'Grupurile de săli organizează sălile într-un arbore, ca să fie mai ușor de găsit: utilizatorii pot filtra programul și calendarul după grup și pot adăuga dintr-odată un grup întreg la o rezervare. Grupurile nu schimbă cine poate vedea sau rezerva o sală, iar sălile care nu sunt în niciun grup pot fi rezervate în continuare: lista sălilor le marchează cu „%s”.';
        $strings['ResourceGroupHelp1'] = 'Folosiți butonul de editare de lângă numele unui grup de săli pentru acțiuni suplimentare.';
        $strings['ResourceGroupHelp2'] = 'Pentru a adăuga săli într-un grup sau a le scoate din el, folosiți opțiunea de adăugare a sălilor din meniul de editare al grupului.';
        $strings['ResourceGroupHelp3'] = 'Pentru a pune un grup în interiorul altui grup, folosiți opțiunea de mutare din meniul de editare al grupului.';
        $strings['SearchResources'] = 'Caută săli';
        $strings['NotInAnyGroup'] = 'În niciun grup';
        $strings['Selected'] = 'Selectate';
        $strings['NotSelected'] = 'Neselectate';
        $strings['TopLevelGroup'] = 'Nivel superior';
        $strings['ResourceGroupSaveError'] = 'Modificarea nu a putut fi salvată. Reîncărcați pagina pentru a vedea grupurile de săli așa cum sunt salvate.';
        $strings['Refresh'] = 'Reîmprospătează';
        $strings['AddAccessories'] = 'Adaugă accesorii';
        $strings['Accessory'] = 'Accesorii';
        $strings['QuantityRequested'] = 'Cantitate solicitată';
        $strings['CreatingReservation'] = 'Creează rezervarea';
        $strings['UpdatingReservation'] = 'Actualizează rezervarea';
        $strings['DeleteWarning'] = 'Această acțiune este permanentă și nu poate fi recuperată!';
        $strings['DeleteAccessoryWarning'] = 'Ștergând acest accesoriu, vor fi șterse toate rezervările.';
        $strings['AddAccessory'] = 'Adaugă accesoriu';
        $strings['AddBlackout'] = 'Adaugă blackout\scoatere din circuit (interval în care nu se pot face rezervări)';
        $strings['AllResourcesOn'] = 'Toate resursele ON';
        $strings['Reason'] = 'Motiv';
        $strings['BlackoutShowMe'] = 'Arată rezervările în conflict';
        $strings['BlackoutDeleteConflicts'] = 'Șterge rezervările în conflict';
        $strings['Filter'] = 'Filtreaza';
        $strings['Between'] = 'Între';
        $strings['CreatedBy'] = 'Creat de';
        $strings['BlackoutCreated'] = 'Scoatere din circuit creată!';
        $strings['BlackoutNotCreated'] = 'Scoaterea din circuit nu a putut fi creată!';
        $strings['BlackoutConflicts'] = 'Există scoateri din circuit în conflict';
        $strings['ReservationConflicts'] = 'Există perioade ale rezervării în conflict';
        $strings['UsersInGroup'] = 'Utilizatori în acest grup';
        $strings['Browse'] = 'Răsfoiți';
        $strings['DeleteGroupWarning'] = 'Ștergând acest grup veți șterge toate permisiunile asociate. Anumiți utilizatori din acest grup ar putea pierde accesul la resurse.';
        $strings['WhatRolesApplyToThisGroup'] = 'Ce rol se aplică acestui grup?';
        $strings['WhoCanManageThisGroup'] = 'Cine poate gestiona acest grup?';
        $strings['AddGroup'] = 'Adaugă grup';
        $strings['AllQuotas'] = 'Toate cotele alocate';
        $strings['QuotaReminder'] = 'Atenție: Cotele sunt aplicate în funcție de fusul orar al calendarului.';
        $strings['AllReservations'] = 'Toate rezervările';
        $strings['PendingReservations'] = 'Rezervări în așteptare';
        $strings['Approving'] = 'Aprobare';
        $strings['MoveToSchedule'] = 'Du-te la calendar';
        $strings['DeleteResourceWarning'] = 'Ștergând această resursă veți șterge inclusiv toate datele asociate';
        $strings['DeleteResourceWarningReservations'] = 'toate rezervările trecute, actuale și viitoare asociate cu ea';
        $strings['DeleteResourceWarningPermissions'] = 'alocarea tuturor permisiunilor';
        $strings['DeleteResourceWarningReassign'] = 'Realocați toate resursele pe care nu doriți să le ștergeți';
        $strings['ScheduleLayout'] = 'Aspect (Fus orar %s)';
        $strings['ReservableTimeSlots'] = 'Intervale de timp disponibile pentru rezervare';
        $strings['BlockedTimeSlots'] = 'Intervale de timp blocate';
        $strings['ThisIsTheDefaultSchedule'] = 'Acesta este calendarul prestabilit';
        $strings['DefaultScheduleCannotBeDeleted'] = 'Calendarul prestabilit nu poate fi șters';
        $strings['MakeDefault'] = 'Marchează ca implicit';
        $strings['BringDown'] = 'Mai jos';
        $strings['ChangeLayout'] = 'Schimbă aspectul';
        $strings['AddSchedule'] = 'Adaugă calendar';
        $strings['StartsOn'] = 'Începe în';
        $strings['NumberOfDaysVisible'] = 'Număr de zile vizibile';
        $strings['UseSameLayoutAs'] = 'Folosește același format ca și ';
        $strings['Format'] = 'Format';
        $strings['OptionalLabel'] = 'Etichetă opțională';
        $strings['LayoutInstructions'] = 'Introduceți un interval pentru fiecare rând. Intervalele trebuie să fie furnizate pentru toate cele 24 de ore ale zilei de pornire și se termină la 00:00.';
        $strings['AddUser'] = 'Adaugă utilizator';
        $strings['UserPermissionInfo'] = 'Accesul efectiv la resurse poate fi diferit, în funcție de rolul, permisiunile de grup sau setările de permisiuni externe';
        $strings['DeleteUserWarning'] = 'Ștergând acest utilizator veți elimina toate rezervele sale actuale, viitoare și trecute.';
        $strings['AddAnnouncement'] = 'Adaugă anunț';
        $strings['Announcement'] = 'Anunț';
        $strings['Priority'] = 'Prioritate';
        $strings['Reservable'] = 'Rezervabil';
        $strings['Unreservable'] = 'Nerezervabil';
        $strings['Reserved'] = 'Rezervat';
        $strings['MyReservation'] = 'Rezervările mele';
        $strings['Pending'] = 'În curs';
        $strings['Past'] = 'Trecut';
        $strings['Restricted'] = 'Interzis';
        $strings['ViewAll'] = 'Vezi toate';
        $strings['MoveResourcesAndReservations'] = 'Mută resursele și rezervarea';
        $strings['TurnOffSubscription'] = 'Dezactivați înregistrarea la calendar';
        $strings['TurnOnSubscription'] = 'Se permit inscrieri la acest calendar';
        $strings['SubscribeToCalendar'] = 'Înscrieți-vă la acest calendar';
        $strings['SubscriptionsAreDisabled'] = 'Administratorul a dezactivat înscrierile la calendar';
        $strings['NoResourceAdministratorLabel'] = '(Fără administrator de resurse)';
        $strings['WhoCanManageThisResource'] = 'Cine poate gestiona această resursă?';
        $strings['ResourceAdministrator'] = 'Administrator de resurse';
        $strings['Private'] = 'Privat';
        $strings['Accept'] = 'Acceptă';
        $strings['Decline'] = 'Refuză';
        $strings['ShowFullWeek'] = 'Arată toată săptămâna';
        $strings['CustomAttributes'] = 'Atribute personalizate';
        $strings['AddAttribute'] = 'Adaugă un atribut';
        $strings['EditAttribute'] = 'Modifică un atribut';
        $strings['DisplayLabel'] = 'Etichetă';
        $strings['Type'] = 'Tip';
        $strings['Required'] = 'Obligatoriu';
        $strings['ValidationExpression'] = 'Expresie de validare';
        $strings['PossibleValues'] = 'Valori posibile';
        $strings['SingleLineTextbox'] = 'Casetă de text cu o singură linie';
        $strings['MultiLineTextbox'] = 'Casetă text linii multiple';
        $strings['Checkbox'] = 'Checkbox';
        $strings['SelectList'] = 'Lista de selectare';
        $strings['CommaSeparated'] = 'separat de virgulă';
        $strings['Category'] = 'Categoria';
        $strings['CategoryReservation'] = 'Categorii rezervări';
        $strings['CategoryGroup'] = 'Grup';
        $strings['SortOrder'] = 'Ordine';
        $strings['Title'] = 'Titlu';
        $strings['AdditionalAttributes'] = 'Atribute suplimentare';
        $strings['True'] = 'Adevarat';
        $strings['False'] = 'Fals';
        $strings['ActivationEmailSent'] = 'Veți primi în cel mai scurt timp un e-mail de activare.';
        $strings['AccountActivationError'] = 'Scuze, nu pot activa contul tău';
        $strings['Attachments'] = 'Anexe';
        $strings['AttachFile'] = 'Anexează fișier';
        $strings['Maximum'] = 'max';
        $strings['FindATime'] = 'Gasește un loc liber';
        $strings['ThisWeek'] = 'Săptămâna curentă';
        $strings['DateRange'] = 'Definește interval';
        $strings['Copy'] = 'Copiază';
        $strings['GetReport'] = 'Obține raportul';
        $strings['NoResultsFound'] = 'Nu au fost găsite rezultate care să se potrivească';
        $strings['SaveThisReport'] = 'Salveaza acest raport';
        $strings['ReportSaved'] = 'Raport salvat!';
        $strings['EmailReport'] = 'Trimite raport prin e-mail';
        $strings['ReportSent'] = 'Raport trimis!';
        $strings['RunReport'] = 'Rulează raportul';
        $strings['NoSavedReports'] = 'Nu aveți rapoarte salvate.';
        $strings['CurrentWeek'] = 'Săptămâna curentă';
        $strings['CurrentMonth'] = 'Luna curentă';
        $strings['AllTime'] = 'Oricând';
        $strings['FilterBy'] = 'Filtrează după';
        $strings['Select'] = 'Selectează';
        $strings['List'] = 'Listă';
        $strings['TotalTime'] = 'Timp total';
        $strings['Count'] = 'Contor';
        $strings['Usage'] = 'Folosire';
        $strings['AggregateBy'] = 'Grupeaza după';
        $strings['Range'] = 'Interval';
        $strings['Choose'] = 'Alege';
        $strings['All'] = 'Toate';
        $strings['ViewAsChart'] = 'Vezi ca și grafic';
        $strings['ReservedResources'] = 'Resurse rezervate';
        $strings['ReservedAccessories'] = 'Accesorii rezervate';
        $strings['ResourceUsageTimeBooked'] = 'Folosire resurse - timp rezervat';
        $strings['ResourceUsageReservationCount'] = 'Folosire resurse - Contor rezervări';
        $strings['Top20UsersTimeBooked'] = 'Top 20 utilizatori - Timp rezervat';
        $strings['Top20UsersReservationCount'] = 'Top 20 utilizatori - Contor rezervări';
        $strings['IncludeDeleted'] = 'Include Rezervările șterse';
        $strings['Columns'] = 'Coloane';
        $strings['DeleteReminderWarning'] = 'Ești sigur că vrei să ștergi asta?';
        $strings['More'] = 'Mai mult';
        $strings['ResourceFilter'] = 'Filtru resurse';
        $strings['ClearFilter'] = 'Șterge filtrele';
        $strings['MinimumCapacity'] = 'Capacitate minimă';
        $strings['ResourceType'] = 'Tipul de resursă';
        $strings['AddResourceType'] = 'Adaugă tip de resursă';
        $strings['NoResourceTypeLabel'] = '(niciunul)';
        $strings['ResourceAvailability'] = 'Disponibilitate resurse';
        $strings['UnavailableAllDay'] = 'Nu este disponibilă întreaga zi';
        $strings['AvailableUntil'] = 'Disponibilă până';
        $strings['AvailableBeginningAt'] = 'Disponibilă începând de';
        $strings['Available'] = 'Disponibilă';
        $strings['Unavailable'] = 'Nu este disponibilă';
        $strings['Day'] = 'Zi';
        $strings['NotifyWhenAvailable'] = 'Notifică-mă când este disponibilă';
        $strings['AddingToWaitlist'] = 'Adauga la lista de așteptare';
        $strings['WaitlistRequestAdded'] = 'Veți fi notificat când intervalul de timp devine disponibil';
        $strings['Reserve'] = 'Rezervă';
        $strings['AllDay'] = 'Toată ziua';
        $strings['Everyday'] = 'În fiecare zi';
        $strings['IncludingCompletedReservations'] = 'Include rezervările completate';
        $strings['NotCountingCompletedReservations'] = 'Nu include rezervările completate';
        $strings['RetrySkipConflicts'] = 'Sari peste rezervările în conflict';
        $strings['Retry'] = 'Reîncearcă';
        $strings['RemoveExistingPermissions'] = 'Ștergi permisiunile existente?';
        $strings['Continue'] = 'Continuă';
        $strings['WeNeedYourEmailAddress'] = 'Avem nevoie de adresa de email pentru a efectua rezervarea';
        $strings['ResourceColor'] = 'Culoarea resursei';
        $strings['DateTime'] = 'Dată oră';
        $strings['AutoReleaseNotification'] = 'Eliberată automat dacă nu se face Check In în %s minute';
        $strings['RequiresCheckInNotification'] = 'Check In/Out obligatoriu';
        $strings['NoCheckInRequiredNotification'] = 'Check In/Out opțional';
        $strings['MoreOptions'] = 'Mai multe opțiuni';
        $strings['SendAsEmail'] = 'Trimite ca și e-mail';
        $strings['Schedules'] = 'Orar de funcționare';
        $strings['MoreResourceActions'] = 'Mai multe acțiuni';
        $strings['ScheduleConcurrentMaximum'] = 'Un total de <b>%s</b> săli pot fi rezervate concomitent';
        $strings['ScheduleConcurrentMaximumNone'] = 'Nu există limită de săli rezervate concomitent';
        $strings['ScheduleMaximumConcurrent'] = 'Număr maxim de săli rezervate concomitent';
        $strings['ScheduleMaximumConcurrentNote'] = 'Când este setat, numărul maxim de resurse care pot fi rezervate concomitent pentru acest orar va fi limitat.';
        $strings['ScheduleResourcesPerReservationMaximum'] = 'Fiecare rezervare este limitată la maxim <b>%s</b> săli';
        $strings['ScheduleResourcesPerReservationNone'] = 'Nu există limită la numărul de săli per rezervare';
        $strings['ScheduleResourcesPerReservation'] = 'Numărul maxim de săli per rezervare';
        $strings['ResourceConcurrentReservations'] = 'Permite %s rezervări concomitente';
        $strings['ResourceConcurrentReservationsNone'] = 'Nu permite rezervări concomitente';
        $strings['AllowConcurrentReservations'] = 'Permite rezervări concomitente';


        // Errors
        $strings['LoginError'] = 'Username sau parolă greșite';
        $strings['ReservationFailed'] = 'Rezervarea dvs. nu poate fi acceptată' ;
        $strings['MinNoticeError'] = 'Această rezervare necesită o notificare prealabilă. Prima dată disponibilă pentru rezervare este %s.';
        $strings['MaxNoticeError'] = 'Această rezervare nu poate fi făcută cu atât de mult timp în avans. Cea mai târzie dată pentru care se poate face rezervarea este %s.';
        $strings['MinDurationError'] = 'Rezervarea trebuie să fie de cel puțin %s.';
        $strings['MaxDurationError'] = 'Această rezervare nu poate dura mai mult de %s.';
        $strings['ConflictingAccessoryDates'] = 'Nu sunt suficiente din următoarele accesorii:';
        $strings['NoResourcePermission'] = 'Nu aveți permisiunea de a avea acces la una sau mai multe din resursele necesare';
        $strings['ConflictingReservationDates'] = 'Există rezervări contradictorii cu privire la următoarele date:';
        $strings['StartDateBeforeEndDateRule'] = 'Data de începere trebuie să fie anterioară datei de încheiere';
        $strings['RecurringWithoutTerminationRule'] = 'O dată de încheiere este necesară pentru blocările recurente.';
        $strings['StartIsInPast'] = 'Data de inceput nu poate fi stabilită în trecut';
        $strings['EmailDisabled'] = 'Administratorul a restricționat notificarea prin e-mail';
        $strings['ValidLayoutRequired'] = 'Sloturile trebuie indicate pentru toate cele 24 de ore ale zilei, începând și terminând la ora 12:00 AM.';

        // Page Titles
        $strings['CreateReservation'] = 'Creeaza o rezervare';
        $strings['EditReservation'] = 'Modifică rezervarea';
        $strings['LogIn'] = 'Log In';
        $strings['ManageReservations'] = 'Administrează Rezervările';
        $strings['AwaitingActivation'] = 'Activări în așteptare';
        $strings['PendingApproval'] = 'Aprobări în așteptare';
        $strings['ManageSchedules'] = 'Administrează orar de funcționare';
        $strings['ManageResources'] = 'Administrează săli';
        $strings['ManageAccessories'] = 'Accesorii';
        $strings['ManageUsers'] = 'Utilizatori';
        $strings['ManageGroups'] = 'Grupuri';
        $strings['ManageQuotas'] = 'Administrează cotele';
        $strings['ManageBlackouts'] = 'Administrează blackout-uri';
        $strings['MyDashboard'] = 'Panoul meu de control';
        $strings['ServerSettings'] = 'Setări server';
        $strings['Dashboard'] = 'Panou de control';
        $strings['Help'] = 'Ajutor';
        $strings['Bookings'] = 'Rezervări';
        $strings['Schedule'] = 'Orar';
        $strings['Reservations'] = 'Rezervările';
        $strings['Account'] = 'Cont';
        $strings['EditProfile'] = 'Modifică profilul meu';
        $strings['FindAnOpening'] = 'Gasește un loc liber';
        $strings['OpenInvitations'] = 'Deschide invitații';
        $strings['MyCalendar'] = 'Calendarul meu';
        $strings['ResourceCalendar'] = 'Calendarul sălilor';
        $strings['Reservation'] = 'Rezervare noua';
        $strings['Install'] = 'Instalează';
        $strings['ChangePassword'] = 'Schimbă parola';
        $strings['MyAccount'] = 'Contul meu';
        $strings['Profile'] = 'Profil';
        $strings['ApplicationManagement'] = 'Gestioneaza aplicația';
        $strings['ForgotPassword'] = 'Am uitat parola';
        $strings['NotificationPreferences'] = 'Preferințe de notificare';
        $strings['ManageAnnouncements'] = 'Administrează anunțurile';
        $strings['LookAndFeel'] = 'Aspect aplicație';
        $strings['ManageConfiguration'] = 'Configurare aplicație';
        $strings['ManageResourceTypes'] = 'Tipuri de resurse';
        $strings['ManageResourceGroups'] = 'Grupuri de resurse';
        $strings['ManageResourceStatus'] = 'Statusuri resurse';
        $strings['ResourceStatus'] = 'Status resursă';
        $strings['AllResourceTypes'] = 'Toate tipurile de resurse';
        $strings['AllResourceStatuses'] = 'Toate statusurile de resurse';
        $strings['ImportResources'] = 'Importă resurse';
        $strings['ExportResources'] = 'Exportă resurse';
        $strings['BulkResourceUpdate'] = 'Actulizare în masă săli';
        $strings['BulkResourceDelete'] = 'Ștergere în masă săli';
        $strings['Reports'] = 'Rapoarte';
        $strings['GenerateReport'] = 'Creeaza un raport nou';
        $strings['MySavedReports'] = 'Rapoartele mele salvate';
        $strings['CommonReports'] = 'Rapoarte comune';
        $strings['Responsibilities'] = 'Responsabilități';
        $strings['GroupReservations'] = 'Rezervări de grup';
        $strings['ResourceReservations'] = 'Rezervări resurse';
        $strings['SearchReservations'] = 'Caută rezervări';
        //

        // Day representations
        $strings['DaySundaySingle'] = 'D';
        $strings['DayMondaySingle'] = 'L';
        $strings['DayTuesdaySingle'] = 'M';
        $strings['DayWednesdaySingle'] = 'M';
        $strings['DayThursdaySingle'] = 'J';
        $strings['DayFridaySingle'] = 'V';
        $strings['DaySaturdaySingle'] = 'S';

        $strings['DaySundayAbbr'] = 'Dum';
        $strings['DayMondayAbbr'] = 'Lun';
        $strings['DayTuesdayAbbr'] = 'Mar';
        $strings['DayWednesdayAbbr'] = 'Mie';
        $strings['DayThursdayAbbr'] = 'Joi';
        $strings['DayFridayAbbr'] = 'Vin';
        $strings['DaySaturdayAbbr'] = 'Sam';

        // Email Subjects
        $strings['ReservationApprovedSubject'] = 'Rezervarea ta a fost aprobată';
        $strings['ReservationCreatedSubject'] = 'Rezervarea ta a fost creată';
        $strings['ReservationUpdatedSubject'] = 'Rezervarea ta a fost actualizată';
        $strings['ReservationDeletedSubject'] = 'Rezervarea ta a fost ștearsă';
        $strings['ReservationCreatedAdminSubject'] = 'Notificare: o rezervare a fost creată';
        $strings['ReservationUpdatedAdminSubject'] = 'Notificare: o rezervare a fost modificată';
        $strings['ReservationDeleteAdminSubject'] = 'Notificare: o rezervare a fost ștearsă';
        $strings['ReservationApprovalAdminSubject'] = 'Notificare: Rezervarea are nevoie de aprobarea ta';
        $strings['ParticipantAddedSubject'] = 'Notifica participarea la o activitate rezervata';
        $strings['ParticipantDeletedSubject'] = 'Rezervare ștearsă';
        $strings['InviteeAddedSubject'] = 'Invitație la rezervare';
        $strings['ResetPasswordRequest'] = 'Cerere de resetare parolă';
        $strings['ForgotPasswordEmailSent'] = 'Un email a fost transmis în care sunt furnizate instrucțiuni pentru resetarea parolei';
        
        $strings['ActivateYourAccount'] = 'Activează-ți contul';
        $strings['ReportSubject'] = 'Raportul cerut: (%s)';
        $strings['ReservationStartingSoonSubject'] = 'Rezervarea pentru %s începe în curând';
        $strings['ReservationEndingSoonSubject'] = 'Rezervarea pentru %s se termină în curând';
        $strings['UserAdded'] = 'Utilizator nou adăugat';
        $strings['UserDeleted'] = 'Utilizatorul %s a fost șters de %s';
        $strings['GuestAccountCreatedSubject'] = 'Detaliile contului tău pentru %s';
        $strings['AccountCreatedSubject'] = 'Detaliile contului tău pentru %s';
        $strings['InviteUserSubject'] = '%s te-a invitat în %s';

        $strings['ReservationApprovedSubjectWithResource'] = 'Rezervarea a fost aprobată pentru %s';
        $strings['ReservationCreatedSubjectWithResource'] = 'Rezervarea a fost creată pentru %s';
        $strings['ReservationUpdatedSubjectWithResource'] = 'Rezervarea a fost actualizată pentru %s';
        $strings['ReservationDeletedSubjectWithResource'] = 'Rezervarea a fost ștearsă pentru %s';
        $strings['ReservationCreatedAdminSubjectWithResource'] = 'Notificare: Rezervare creată pentru %s';
        $strings['ReservationUpdatedAdminSubjectWithResource'] = 'Notificare: Rezervare actualizată pentru %s';
        $strings['ReservationDeleteAdminSubjectWithResource'] = 'Notificare: Rezervare ștearsă pentru %s';
        $strings['ReservationApprovalAdminSubjectWithResource'] = 'Notificare: Rezervarea pentru %s are nevoie de aprobarea ta';
        $strings['ParticipantAddedSubjectWithResource'] = '%s te-a adăugat pe o rezervare pentru %s';
        $strings['ParticipantUpdatedSubjectWithResource'] = '%s a actualizat rezervarea pentru %s';
        $strings['ParticipantDeletedSubjectWithResource'] = '%s a șters rezervarea pentru %s';
        $strings['InviteeAddedSubjectWithResource'] = '%s te-a invitat pe o rezervare pentru %s';
        $strings['MissedCheckinEmailSubject'] = 'Check In pierdut pentru %s';
        $strings['ReservationShareSubject'] = '%s a împărtășit o rezervare cu %s';
        $strings['ReservationSeriesEndingSubject'] = 'Recurența rezervărilor pentru %s se termină pe %s';
        $strings['ReservationParticipantAccept'] = '%s ți-a acceptat invitația la rezervare pentru %s de pe %s';
        $strings['ReservationParticipantDecline'] = '%s ți-a respins invitația la rezervare pentru %s de pe %s';
        $strings['ReservationParticipantJoin'] = '%s s-a alăturat rezervării pentru %s de pe %s';
        $strings['ReservationAvailableSubject'] = '%s este disponibilă pe %s';
        $strings['ResourceStatusChangedSubject'] = 'Disponibilitatea sălii %s s-a schimbat';
        //End Email Subjects

        //NEEDS CHECKING
        //Past Reservations
        $strings['NoPastReservations'] = 'Nu aveți rezervări anterioare';
        $strings['PastReservations'] = 'Rezervări Anterioare';
        $strings['AllNoPastReservations'] = 'Nu există rezervări anterioare în ultimele %s zile';
        $strings['AllPastReservations'] = 'Toate Rezervările Anterioare';
        $strings['Yesterday'] = 'Ieri';
        $strings['EarlierThisWeek'] = 'Mai devreme în această săptămână';
        $strings['PreviousWeek'] = 'Săptămâna trecută';
        //End Past Reservations

        //Group Upcoming Reservations
        $strings['NoGroupUpcomingReservations'] = 'Grupul tău nu are rezervări viitoare';
        $strings['GroupUpcomingReservations'] = 'Viitoarele rezervări ale grupului meu';
        //End Group Upcoming Reservations

        //Facebook Login SDK Error
        $strings['FacebookLoginErrorMessage'] = 'A apărut o eroare la autentificarea cu Facebook. Vă rugăm să încercați din nou.';
        //End Facebook Login SDK Error

        //Pending Approval Reservations in Dashboard
        $strings['NoPendingApprovalReservations'] = 'Nu aveți rezervări în așteptare de aprobare';
        $strings['PendingApprovalReservations'] = 'Rezervări în așteptare de aprobare';
        $strings['LaterThisMonth'] = 'Mai târziu în acest lună';
        $strings['LaterThisYear'] = 'Mai târziu în acest an';
        //End Pending Approval Reservations in Dashboard

        //Missing Check In/Out Reservations in Dashboard
        $strings['NoMissingCheckOutReservations'] = 'Nu există Check Out-uri ratate';
        $strings['MissingCheckOutReservations'] = 'Check Out-uri ratate';
        //End Missing Check In/Out Reservations in Dashboard

        //Schedule Resource Permissions
        $strings['NoResourcePermissions'] = 'Nu puteți vedea detaliile rezervării deoarece nu aveți permisiuni pentru niciunul dintre resursele din această rezervare';
        //End Schedule Resource Permissions
        //END NEEDS CHECKING

        //View Resource
        $strings['Check'] = 'Verifică';
        $strings['PermissionType'] = 'Tipuri de permisiuni';
        $strings['NoResourcesToView'] = 'Nu sunt resurse disponibile';
        //End View Resource


        $this->Strings = $strings;
        return $this->Strings;
    }

    protected function _LoadDays()
    {
        $days = parent::_LoadDays();

        /***
        DAY NAMES
        All of these arrays MUST start with Sunday as the first element
        and go through the seven day week, ending on Saturday
         ***/
        // The full day name
        $days['full'] = ['Duminica', 'Luni', 'Marti', 'Miercuri', 'Joi', 'Vineri', 'Sambata'];
        // The three letter abbreviation
        $days['abbr'] = ['Du', 'Lu', 'Ma', 'Mi', 'Jo', 'Vi', 'Sa'];
        // The two letter abbreviation
        $days['two'] = ['Du', 'Lu', 'Ma', 'Mi', 'Jo', 'Vi', 'Sa'];
        // The one letter abbreviation
        $days['letter'] = ['D', 'L', 'M', 'M', 'J', 'V', 'S'];

        $this->Days = $days;
        return $this->Days;
    }

    protected function _LoadMonths()
    {
        $months = parent::_LoadMonths();

        /***
        MONTH NAMES
        All of these arrays MUST start with January as the first element
        and go through the twelve months of the year, ending on December
         ***/
        // The full month name
        $months['full'] = ['Ianuarie', 'Februarie', 'martie', 'Aprilie', 'Mai', 'Iunie', 'Iulie', 'August', 'Septembrie', 'Octombrie', 'Noiembrie', 'Decembrie'];
        // The three letter month name
        $months['abbr'] = ['Ian', 'Feb', 'Mar', 'Apr', 'Mai', 'Iun', 'Iul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        $this->Months = $months;
        return $this->Months;
    }

    protected function _LoadLetters()
    {
        $this->Letters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z'];
        return $this->Letters;
    }

    protected function _GetHtmlLangCode()
    {
        return 'ro';
    }
}
