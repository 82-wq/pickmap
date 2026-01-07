@push("js")
    <script>
        // -------------location------------
        let CountryList = null;
        let StateList = null;
        let CityList = null;
        let CountryList2 = null;
        let StateList2 = null;
        let CityList2 = null;
        let CountryList3 = null;
        let StateList3 = null;
        let CityList3 = null;

        $(document).ready(function (){GetLocationList();})

        function GetLocationList(object,position) {
            let url = '/api/panel/v1/country';
            ajaxSender(url, 'get', 'get', '', function (res) {
                CountryList = res.data;
                generateCountry(0, false, null, true, CountryList);
                // setTab(object,position);
                reloadSelect2();
            });
        }

        function runLocationChanges(countryId, stateId, cityId, countryElement, stateElement, cityElement) {
            if (countryId) {
                let LocationObject = $(countryElement).closest('.form_location_information')[0];
                generateCountry(countryId, false, LocationObject, false, CountryList);
                // console.log(countryId,CountryList,LocationObject)
                showLoading(true);
                // let LocationObjectState = $(stateElement).closest('.form_location_information')[0];
                let url = '/api/panel/v1/country/' + countryId + '/state';
                ajaxSender(url, 'get', 'get', '', function (res) {
                    StateList = res.data;
                    generateState(countryId, stateId, false, LocationObject, StateList);
                    if (stateId) {
                        // let LocationObjectCity = $(cityElement).closest('.form_location_information')[0];
                        let url = '/api/panel/v1/state/' + stateId + '/city';
                        ajaxSender(url, 'get', 'get', '', function (res) {
                            CityList = res.data;
                            generateCity(stateId, cityId, false, LocationObject, CityList);
                            showLoading(false);
                        })
                    }
                    showLoading(false);
                })
            }else{
                let LocationObjectCountry = $(countryElement).closest('.form_location_information')[0];
                generateCountry(0, false, LocationObjectCountry, false, CountryList);
            }
        }

        function runLocationChanges2(countryId, stateId, cityId, countryElement, stateElement, cityElement) {
            if (countryId) {
                let LocationObject = $(countryElement).closest('.form_location_information')[0];
                generateCountry(countryId, false, LocationObject, false, CountryList);
                showLoading(true);
                // let LocationObjectState = $(stateElement).closest('.form_location_information')[0];
                let url = '/api/panel/v1/country/' + countryId + '/state';
                ajaxSender(url, 'get', 'get', '', function (res) {
                    StateList2 = res.data;
                    generateState2(countryId, stateId, false, LocationObject, res.data);
                    if (stateId) {
                        showLoading(true);
                        // let LocationObjectCity = $(cityElement).closest('.form_location_information')[0];
                        let url = '/api/panel/v1/state/' + stateId + '/city';
                        ajaxSender(url, 'get', 'get', '', function (res) {
                            CityList2 = res.data;
                            generateCity2(stateId, cityId, false, LocationObject, res.data);
                            showLoading(false);
                        })
                    }
                    showLoading(false);
                })
            }else{
                let LocationObject = $(countryElement).closest('.form_location_information')[0];
                generateCountry(0, false, LocationObject, false, CountryList);
            }
        }

        function runLocationChanges3(countryId, stateId, cityId, countryElement, stateElement, cityElement) {
            if (countryId) {
                let LocationObject = $(countryElement).closest('.form_location_information')[0];
                generateCountry(countryId, false, LocationObject, false, CountryList);
                loading(1);
                let url = '/api/panel/v1/country/' + countryId + '/state';
                ajaxSender(url, 'get', 'get', '', function (res) {
                    StateList3 = res.data;
                    generateState3(countryId, stateId, false, LocationObject, res.data);
                    if (stateId) {
                        loading(1);
                        let url = '/api/panel/v1/state/' + stateId + '/city';
                        ajaxSender(url, 'get', 'get', '', function (res) {
                            CityList3 = res.data;
                            generateCity3(stateId, cityId, false, LocationObject, res.data);
                            loading(-1);
                        })
                    }
                    loading(-1);
                })
            }else{
                let LocationObject = $(countryElement).closest('.form_location_information')[0];
                generateCountry(0, false, LocationObject, false, CountryList);
            }
        }

        function changeCountry(object) {
            let LocationObject = $(object).closest('.form_location_information')[0];
            let countryId = $(object).val();
            if (countryId) {
                loading(1);
                let url = '/api/panel/v1/country/' + countryId + '/state';
                ajaxSender(url, 'get', 'get', '', function (res) {
                    StateList = res.data;
                    generateState(countryId, 0, false, LocationObject, res.data);
                    generateCity(0, 0, false, LocationObject);
                    loading(-1);
                })
            }
        }

        function changeCountry2(object) {
            let LocationObject = $(object).closest('.form_location_information')[0];
            let countryId = $(object).val();
            if (countryId) {
                loading(1);
                let url = '/api/panel/v1/country/' + countryId + '/state';
                ajaxSender(url, 'get', 'get', '', function (res) {
                    StateList2 = res.data;
                    generateState2(countryId, 0, false, LocationObject, res.data);
                    generateCity2(0, 0, false, LocationObject);
                    loading(-1);
                })
            }
        }

        function changeCountry3(object) {
            let LocationObject = $(object).closest('.form_location_information')[0];
            let countryId = $(object).val();
            if (countryId) {
                loading(1);
                let url = '/api/panel/v1/country/' + countryId + '/state';
                ajaxSender(url, 'get', 'get', '', function (res) {
                    StateList3 = res.data;
                    generateState3(countryId, 0, false, LocationObject, res.data);
                    generateCity3(0, 0, false, LocationObject);
                    loading(-1);
                })
            }
        }

        function changeState(object) {
            let LocationObject = $(object).closest('.form_location_information')[0];
            let stateId = $(object).val();
            if (stateId) {
                loading(1);
                let url = '/api/panel/v1/state/' + stateId + '/city';
                ajaxSender(url, 'get', 'get', '', function (res) {
                    CityList = res.data;
                    generateCity(stateId, 0, false, LocationObject, res.data);
                    loading(-1);
                })
            }
        }

        function changeState2(object) {
            let LocationObject = $(object).closest('.form_location_information')[0];
            let stateId = $(object).val();
            if (stateId) {
                loading(1);
                let url = '/api/panel/v1/state/' + stateId + '/city';
                ajaxSender(url, 'get', 'get', '', function (res) {
                    CityList2 = res.data;
                    generateCity2(stateId, 0, false, LocationObject, res.data);
                    loading(-1);
                })
            }
        }

        function changeState3(object) {
            let LocationObject = $(object).closest('.form_location_information')[0];
            let stateId = $(object).val();
            if (stateId) {
                loading(1);
                let url = '/api/panel/v1/state/' + stateId + '/city';
                ajaxSender(url, 'get', 'get', '', function (res) {
                    CityList3 = res.data;
                    generateCity3(stateId, 0, false, LocationObject, res.data);
                    loading(-1);
                })
            }
        }

        function generateCountry(selected = 0, filter = false, parentTag = null, all = false, list) {
            let text = generateOptionSelect('{{__('Choose item')}}', list, selected, filter);
            if (parentTag) {
                $(parentTag).find('.country_id').html(text);
            } else if (all) {
                $('.country_id').html(text);
            } else {
                return text;
            }
        }

        function generateState(countryId, selected = 0, filter = false, parentTag = null, list) {
            let text = '';
            $.each(CountryList, function (key, value) {
                if (value.id == countryId) {
                    text = generateOptionSelect('{{__('Choose item')}}', list, selected, filter);
                }
            })
            if (parentTag) {
                $(parentTag).find('.state_id').html(text);
                console.log($(parentTag).find('.state_id'))
            } else {
                console.log('wrong place')
                return text;
            }
        }

        function generateState2(countryId, selected = 0, filter = false, parentTag = null, list) {
            let text = '';
            $.each(CountryList, function (key, value) {
                if (value.id == countryId) {
                    text = generateOptionSelect('{{__('Choose item')}}', list, selected, filter);
                }
            })
            if (parentTag) {
                console.log($(parentTag).find('.state_id'))
                $(parentTag).find('.state_id').html(text);
            } else {
                return text;
            }
        }

        function generateState3(countryId, selected = 0, filter = false, parentTag = null, list) {
            let text = '';
            $.each(CountryList, function (key, value) {
                if (value.id == countryId) {
                    text = generateOptionSelect('{{__('Choose item')}}', list, selected, filter);
                }
            })
            if (parentTag) {
                $(parentTag).find('.state_id').html(text);
            } else {
                return text;
            }
        }

        function generateCity(stateId, selected = 0, filter = false, parentTag = null, list) {
            let text = '';
            $.each(StateList, function (key, value) {
                if (value.id == stateId) {
                    text = generateOptionSelect('{{__('Choose item')}}', list, selected, filter);
                }
            })
            if (parentTag) {
                $(parentTag).find('.city_id').html(text);
            } else {
                return text;
            }
        }

        function generateCity2(stateId, selected = 0, filter = false, parentTag = null, list) {
            let text = '';
            $.each(StateList2, function (key, value) {
                if (value.id == stateId) {
                    text = generateOptionSelect('{{__('Choose item')}}', list, selected, filter);
                }
            })
            if (parentTag) {
                $(parentTag).find('.city_id').html(text);
            } else {
                return text;
            }
        }

        function generateCity3(stateId, selected = 0, filter = false, parentTag = null, list) {
            let text = '';
            $.each(StateList3, function (key, value) {
                if (value.id == stateId) {
                    text = generateOptionSelect('{{__('Choose item')}}', list, selected, filter);
                }
            })
            if (parentTag) {
                $(parentTag).find('.city_id').html(text);
            } else {
                return text;
            }
        }

        function generateOptionSelect(placeholder, data, selected = null, filter = false) {
            if (filter) {
                text += '<option value="" selected>all Item</option>';
            } else if (placeholder != null) {
                var text = '<option value="" disabled selected>' + placeholder + '</option>';
            }
            if (data != null) {
                $.each(data, function (key, value) {
                    text += `<option value="${value['id']}" ${isSelected(value['id'], selected)}>${value['full_name']}</option>`;
                });
            }
            return text;
        }

        function reloadSelect2() {
            $('select.select2').select2();
            $('select.select2-multiple').select2();
        }

    </script>

@endpush
